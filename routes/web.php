<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'stack' => [
            'laravel' => Application::VERSION,
            'vue' => '3.5',
        ],
    ]);
})->name('home');

Route::post('/locale', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'in:id,en'],
    ]);

    $request->session()->put('locale', $validated['locale']);
    Cookie::queue(SetLocale::COOKIE_NAME, $validated['locale'], 60 * 24 * 30);

    return back();
})->name('locale.update');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'show'])->name('show');
    Route::post('/items', [CartController::class, 'store'])->name('items.store');
    Route::patch('/items/{itemId}', [CartController::class, 'update'])->name('items.update');
    Route::delete('/items/{itemId}', [CartController::class, 'destroy'])->name('items.destroy');
    Route::post('/voucher', [CartController::class, 'applyVoucher'])->name('voucher.apply');
    Route::delete('/voucher', [CartController::class, 'removeVoucher'])->name('voucher.remove');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::post('/shipping-rates', [CheckoutController::class, 'shippingRates'])->name('shipping-rates');
    Route::post('/', [CheckoutController::class, 'store'])->name('store');
    Route::get('/mock-pay/{order:order_number}', [CheckoutController::class, 'showMockPayment'])->name('mock-pay.show');
    Route::post('/mock-pay/{order:order_number}', [CheckoutController::class, 'processMockPayment'])->name('mock-pay.process');
});
