<?php

use App\Models\User;
use App\Models\UserExtension;
use Illuminate\Support\Facades\Storage;

test('legacy kyc files are moved to the private disk and paths are updated', function () {
    Storage::fake('public');
    Storage::fake('local');

    $user = User::factory()->create();
    $extension = UserExtension::create([
        'user_id' => $user->id,
        'front_nric_image' => 'front-nric-images/test.png',
    ]);

    Storage::disk('public')->put('front-nric-images/test.png', 'sensitive');

    $this->artisan('app:migrate-kyc-to-private', ['--force' => true])
        ->assertExitCode(0);

    Storage::disk('local')->assertExists('kyc/front-nric-images/test.png');
    Storage::disk('public')->assertMissing('front-nric-images/test.png');

    expect($extension->fresh()->front_nric_image)->toBe('kyc/front-nric-images/test.png');
});
