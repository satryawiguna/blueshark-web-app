<?php

use App\Http\Controllers\KycDocumentController;
use App\Livewire\LandingPage\Solo1;
use App\Livewire\Order\OrderInvoicePrint;
use App\Livewire\Order\OrderReceipt;
use App\Livewire\POS\MainPosPage;
use App\Livewire\Subscribe\Battery\MainPage;
use App\Livewire\Subscribe\Complete;
use App\Models\User;
use Illuminate\Routing\Middleware\ValidateSignature;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Local development only: bypass IDS and log in as a real user.
// Safeguarded by APP_ENV=local so it never exists outside local machines.
if (app()->environment('local')) {
    Route::get('dev-login/{user?}', function (?User $user = null) {
        abort_unless(app()->environment('local'), 404);

        // No id given -> pick the first super_admin so it "just works".
        $user ??= User::role('super_admin')->orderBy('id')->first();

        abort_unless($user, 404, 'No super_admin user found.');

        Auth::login($user);

        return redirect()->intended('/admin');
    })->name('dev-login');
}

// Route::get('/', function () {
//     if (!Auth::check())
//         return redirect('/login');
//     else
//         return redirect('/admin');
// });

Route::get('/', function (\Illuminate\Http\Request $request) {
    if ($request->has('token')) {
        return app(\App\Http\Controllers\AccessTokenController::class)->index($request);
    }

    return redirect('lp/solo1');
});

Route::get('order-receipt/{id}', OrderReceipt::class)
    ->middleware(ValidateSignature::class)
    ->name('order-receipt');

Route::get('kyc/{userExtension}/{document}', KycDocumentController::class)
    ->middleware('auth')
    ->name('kyc.document');

Route::middleware(['auth'])->group(function () {
    Route::get('print-order/{id}', OrderInvoicePrint::class)->name('print-order');
});

Route::get('/admin/login', function () {
    return redirect('/login');
});

Route::group([
    'prefix' => 'admin',
    'middleware' => ['auth', 'can:create,'.\App\Models\Order::class],
], function () {
    Route::get('pos/create', MainPosPage::class);
});

Route::group(['prefix' => 'lp'], function () {
    Route::get('solo1', Solo1::class)->name('lp.solo1');
});

Route::group(['prefix' => 'subscribe', 'as' => 'subscribe.'], function () {
    Route::get('/', function () {
        return redirect()->route('subscribe.battery');
    });
    Route::get('/battery', MainPage::class)->name('battery');
    Route::get('/{subscription_code}', Complete::class)->name('complete');
});

Route::prefix('notify')->middleware('throttle:120,1')->group(function () {
    Route::post('{enrollment_id}/enrollment', 'App\Http\Controllers\NotifyController@enrollment')->name('notify.enrollment');
    Route::post('{payment_request_id}/debit', 'App\Http\Controllers\NotifyController@debit')->name('notify.debit');
    Route::post('{payment_request_id}/upg', 'App\Http\Controllers\NotifyController@upg')->name('notify.upg');
});
