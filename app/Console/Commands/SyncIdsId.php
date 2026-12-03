<?php

namespace App\Console\Commands;

use App\Models\User;
use Exception;
use GuzzleHttp\Client;
use IDS\Login\AccessToken;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Helper\ProgressBar;

class SyncIdsId extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-ids-id';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Call IDS API to sync users ids_id';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $access_token = new AccessToken;
        $bearer_token = $access_token->getClientCredentialAccessToken();

        $users = User::whereNull('ids_id')->pluck('phone_no')->toArray();

        if (empty($users)) {
            return false;
        }

        Log::info("Syncing " . count($users) . " users");
        $bar = $this->output->createProgressBar(count($users));
        $bar->start();
        foreach ($users as $idx => $user) {
            Log::info("Syncing user " . ($idx + 1) . " of " . count($users) . ": " . $user);
            // $this->performTask($user);
            syncIdsId($bearer_token, $user);
            $bar->advance();
        }
        $bar->finish();

        return false;
    }
}
