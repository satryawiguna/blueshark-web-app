<?php

namespace App\Console\Commands;

use App\Models\OrderExtension;
use App\Models\UserExtension;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigrateKycToPrivate extends Command
{
    protected $signature = 'app:migrate-kyc-to-private
        {--force : Move files and update database paths}
        {--keep-public : Keep the public copy after moving}';

    protected $description = 'Move legacy KYC files from the public disk to the private local disk';

    private const USER_FIELDS = [
        'front_nric_image',
        'back_nric_image',
        'driving_license_image',
        'selfie_capture',
        'marii_cas_qr_file',
    ];

    private const ORDER_FIELDS = [
        'marii_cas_qr_file',
    ];

    public function handle(): int
    {
        $force = (bool) $this->option('force');
        $keepPublic = (bool) $this->option('keep-public');
        $moved = 0;
        $planned = 0;
        $missing = 0;
        $skipped = 0;

        $this->info($force ? 'Migrating KYC files to the private disk.' : 'Dry run. Use --force to move files.');

        foreach (UserExtension::query()->cursor() as $extension) {
            foreach (self::USER_FIELDS as $field) {
                $result = $this->migratePath($extension, $field, $force, $keepPublic);

                match ($result) {
                    'moved' => $moved++,
                    'planned' => $planned++,
                    'missing' => $missing++,
                    default => $skipped++,
                };
            }
        }

        foreach (OrderExtension::query()->cursor() as $extension) {
            foreach (self::ORDER_FIELDS as $field) {
                $result = $this->migratePath($extension, $field, $force, $keepPublic);

                match ($result) {
                    'moved' => $moved++,
                    'planned' => $planned++,
                    'missing' => $missing++,
                    default => $skipped++,
                };
            }
        }

        $this->newLine();
        $this->info("Moved: {$moved}; planned: {$planned}; missing: {$missing}; skipped: {$skipped}.");

        if (! $force && $planned > 0) {
            $this->warn('Re-run with --force to apply the migration.');
        }

        if ($keepPublic && $moved > 0) {
            $this->warn('Public copies were kept. Delete them after validating the application.');
        }

        return self::SUCCESS;
    }

    private function migratePath(UserExtension|OrderExtension $model, string $field, bool $force, bool $keepPublic): string
    {
        $path = $model->getAttribute($field);

        if (! is_string($path) || $path === '') {
            return 'skipped';
        }

        if (str_starts_with($path, 'kyc/')) {
            return 'skipped';
        }

        $target = 'kyc/'.$path;
        $publicExists = Storage::disk('public')->exists($path);
        $localExists = Storage::disk('local')->exists($target);

        if (! $publicExists && ! $localExists) {
            $this->warn("Missing: {$model->getTable()}#{$model->getKey()} {$field} ({$path})");

            return 'missing';
        }

        if (! $force) {
            $this->line("Would migrate: {$model->getTable()}#{$model->getKey()} {$field} -> {$target}");

            return 'planned';
        }

        if ($publicExists) {
            $contents = Storage::disk('public')->get($path);

            if (! Storage::disk('local')->put($target, $contents)) {
                $this->error("Failed to write: {$target}");

                return 'missing';
            }

            if (! $keepPublic) {
                Storage::disk('public')->delete($path);
            }
        }

        $model->update([$field => $target]);

        return 'moved';
    }
}
