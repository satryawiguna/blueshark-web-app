<?php

use App\Jobs\PromoSoloBroadcastMessageJob;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentRequest;
use App\Models\User;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    Queue::fake();
});

function paymentCallbackPayload(string $reference, float $amount = 100.0, int $status = 1): array
{
    return [
        'data' => [
            'status' => $status,
            'payment_reference' => $reference,
            'payment_amount' => $amount,
        ],
    ];
}

function paymentRequestForCallback(): PaymentRequest
{
    $user = User::factory()->create();
    $order = Order::factory()->create(['customer_id' => $user->id]);

    return PaymentRequest::factory()->create([
        'customer_id' => $user->id,
        'order_id' => $order->id,
        'amount' => 100,
        'payment_reference' => 'REF-CALLBACK-1',
        'status' => 0,
    ]);
}

test('a successful callback creates exactly one payment', function () {
    $paymentRequest = paymentRequestForCallback();

    $this->postJson(
        "/api/payment_callback/promo/{$paymentRequest->id}",
        paymentCallbackPayload('REF-CALLBACK-1')
    )->assertOk()->assertJson(['code' => 200]);

    expect(Payment::where('payment_request_id', $paymentRequest->id)->count())->toBe(1);
    expect($paymentRequest->fresh()->status)->toBe(1);

    Queue::assertPushed(PromoSoloBroadcastMessageJob::class);
});

test('a replayed callback does not create a second payment', function () {
    $paymentRequest = paymentRequestForCallback();

    $this->postJson("/api/payment_callback/promo/{$paymentRequest->id}", paymentCallbackPayload('REF-CALLBACK-1'))
        ->assertOk();

    $this->postJson("/api/payment_callback/promo/{$paymentRequest->id}", paymentCallbackPayload('REF-CALLBACK-1'))
        ->assertOk();

    expect(Payment::where('payment_request_id', $paymentRequest->id)->count())->toBe(1);
});

test('an amount mismatch is rejected without creating a payment', function () {
    $paymentRequest = paymentRequestForCallback();

    $this->postJson(
        "/api/payment_callback/promo/{$paymentRequest->id}",
        paymentCallbackPayload('REF-CALLBACK-1', 99.00)
    )->assertStatus(422);

    expect(Payment::where('payment_request_id', $paymentRequest->id)->count())->toBe(0);
    expect($paymentRequest->fresh()->status)->toBe(0);
});

test('a reference mismatch is ignored without creating a payment', function () {
    $paymentRequest = paymentRequestForCallback();

    $this->postJson(
        "/api/payment_callback/promo/{$paymentRequest->id}",
        paymentCallbackPayload('REF-WRONG')
    )->assertOk();

    expect(Payment::where('payment_request_id', $paymentRequest->id)->count())->toBe(0);
    expect($paymentRequest->fresh()->status)->toBe(0);
});

test('an invalid callback payload is rejected', function () {
    $paymentRequest = paymentRequestForCallback();

    $this->postJson("/api/payment_callback/promo/{$paymentRequest->id}", [])
        ->assertStatus(422);

    expect(Payment::where('payment_request_id', $paymentRequest->id)->count())->toBe(0);
});
