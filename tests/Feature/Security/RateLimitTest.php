<?php

use Illuminate\Support\Facades\Route;

test('partner api and callback routes are rate limited', function () {
    $routes = collect(Route::getRoutes());

    $dashboard = $routes->first(fn ($route) => $route->uri() === 'api/dashboard');
    $callback = $routes->first(fn ($route) => $route->uri() === 'api/payment_callback/promo/{request_id}');
    $notify = $routes->first(fn ($route) => $route->uri() === 'notify/{payment_request_id}/debit');

    expect($dashboard)->not->toBeNull()
        ->and($dashboard->gatherMiddleware())->toContain('throttle:60,1')
        ->and($callback)->not->toBeNull()
        ->and($callback->gatherMiddleware())->toContain('throttle:120,1')
        ->and($notify)->not->toBeNull()
        ->and($notify->gatherMiddleware())->toContain('throttle:120,1');
});
