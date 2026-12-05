<?php

namespace App\Providers;

use App\Contracts\PaymentGatewayInterface;
use App\Contracts\ShippingCalculatorInterface;
use App\Services\Payment\MidtransPaymentGateway;
use App\Services\Payment\MockPaymentGateway;
use App\Services\Shipping\BiteshipShippingCalculator;
use App\Services\Shipping\MockShippingCalculator;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentGatewayInterface::class, function ($app) {
            return match (config('soulensis.payment.driver')) {
                'midtrans' => $app->make(MidtransPaymentGateway::class),
                default => $app->make(MockPaymentGateway::class),
            };
        });

        $this->app->bind(ShippingCalculatorInterface::class, function ($app) {
            return match (config('soulensis.shipping.driver')) {
                'biteship' => $app->make(BiteshipShippingCalculator::class),
                default => $app->make(MockShippingCalculator::class),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The Vite dev server (npm run dev) only exists on this machine. Visitors coming through a tunnel or a
        // real domain must get the built assets, otherwise the page stays blank.
        if (! $this->app->runningInConsole() && ! in_array(request()->getHost(), ['localhost', '127.0.0.1', '::1', '[::1]'], true)) {
            Vite::useHotFile(storage_path('framework/vite.hot.disabled'));
        }
    }
}
