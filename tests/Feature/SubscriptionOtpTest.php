<?php

use App\Models\Subscription;

test('a valid otp verifies and clears the stored hash', function () {
    $subscription = Subscription::factory()->create();
    $subscription->issueOtp('123456');

    expect($subscription->verifyOtp('123456'))->toBeTrue();

    $subscription->refresh();

    expect($subscription->otp_hash)->toBeNull()
        ->and($subscription->otp_expires_at)->toBeNull()
        ->and($subscription->otp_attempts)->toBe(0);
});

test('a wrong otp increments attempts and locks after five failures', function () {
    $subscription = Subscription::factory()->create();
    $subscription->issueOtp('123456');

    for ($i = 0; $i < Subscription::OTP_MAX_ATTEMPTS; $i++) {
        expect($subscription->verifyOtp('000000'))->toBeFalse();
    }

    expect($subscription->fresh()->otp_attempts)->toBe(Subscription::OTP_MAX_ATTEMPTS);
    expect($subscription->verifyOtp('123456'))->toBeFalse();
});

test('an expired otp is rejected', function () {
    $subscription = Subscription::factory()->create();
    $subscription->issueOtp('123456');

    $subscription->forceFill(['otp_expires_at' => now()->subMinute()])->save();

    expect($subscription->verifyOtp('123456'))->toBeFalse();
});
