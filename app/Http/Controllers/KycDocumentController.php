<?php

namespace App\Http\Controllers;

use App\Models\UserExtension;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KycDocumentController extends Controller
{
    private const ALLOWED_DOCUMENTS = [
        'front_nric_image',
        'back_nric_image',
        'driving_license_image',
        'selfie_capture',
        'marii_cas_qr_file',
    ];

    public function __invoke(Request $request, UserExtension $userExtension, string $document)
    {
        abort_unless(in_array($document, self::ALLOWED_DOCUMENTS, true), 404);

        $user = $request->user();

        abort_unless(
            $user && (
                $user->id === $userExtension->user_id
                || $user->hasRole('super_admin')
                || $user->hasRole('sysadmin')
            ),
            403
        );

        $path = $userExtension->{$document};

        abort_unless(is_string($path) && $path !== '', 404);

        $disk = Storage::disk('local');
        $resolved = $path;

        if (! $disk->exists($resolved) && $disk->exists('kyc/'.$resolved)) {
            $resolved = 'kyc/'.$resolved;
        }

        if (! $disk->exists($resolved) && Storage::disk('public')->exists($resolved)) {
            $disk = Storage::disk('public');
        }

        abort_unless($disk->exists($resolved), 404);

        return $disk->response($resolved);
    }
}
