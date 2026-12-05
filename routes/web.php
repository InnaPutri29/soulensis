<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TrackOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/track-order', [TrackOrderController::class, 'index'])->name('track-order');
Route::post('/track-order/reviews', [ReviewController::class, 'store'])->middleware('throttle:10,1')->name('reviews.store');
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/halaman/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'show'])->name('show');
    Route::post('/items', [CartController::class, 'store'])->name('items.store');
    Route::patch('/items/{itemId}', [CartController::class, 'update'])->name('items.update');
    Route::delete('/items/{itemId}', [CartController::class, 'destroy'])->name('items.destroy');
    Route::post('/voucher', [CartController::class, 'applyVoucher'])->name('voucher.apply');
    Route::delete('/voucher', [CartController::class, 'removeVoucher'])->name('voucher.remove');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/shipping-rates', [CheckoutController::class, 'shippingRates'])->name('shipping-rates');
    Route::post('/', [CheckoutController::class, 'store'])->name('store');
    Route::get('/mock-pay/{order:order_number}', [CheckoutController::class, 'showMockPayment'])->name('mock-pay.show');
    Route::post('/mock-pay/{order:order_number}', [CheckoutController::class, 'processMockPayment'])->name('mock-pay.process');
});
