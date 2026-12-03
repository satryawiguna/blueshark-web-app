<?php

use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentCallback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware(['auth:sanctum', 'throttle:60,1']);

Route::middleware(['api', 'throttle:120,1'])->group(function () {
    Route::group(['prefix' => 'payment_callback'], function () {
        Route::post('promo/{request_id}', [PaymentCallback::class, 'promo_callback'])->name('payment_callback.promo_callback');
    });
});

Route::middleware([
    'api',
    // 'universal',
    'client',
    'throttle:60,1',
])->group(
    function () {
        Route::post('dashboard', [DashboardController::class, 'dashboard']);

        Route::group(['prefix' => 'orders'], function () {
            Route::post('/', [OrderController::class, 'listOrder']);
        });
    }
);
