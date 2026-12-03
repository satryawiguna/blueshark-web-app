<?php

use App\Models\Order;
use Illuminate\Support\Facades\URL;

test('an unsigned receipt url is rejected', function () {
    $order = Order::factory()->create();

    $this->get(route('order-receipt', $order->id))
        ->assertForbidden();
});

test('a signed receipt url is accepted', function () {
    $order = Order::factory()->create();

    $url = URL::temporarySignedRoute('order-receipt', now()->addMinutes(5), ['id' => $order->id]);

    $this->get($url)->assertOk();
});
