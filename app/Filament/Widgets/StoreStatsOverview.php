<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\ProductVariant;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Dashboard summary: paid revenue, orders awaiting shipment, and low-stock variant count.
 */
class StoreStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $revenue = (float) Order::where('payment_status', 'paid')->sum('total_amount');

        return [
            Stat::make('Omzet (Lunas)', 'Rp'.number_format($revenue, 0, ',', '.')),
            Stat::make('Perlu Dikirim', Order::where('payment_status', 'paid')->where('order_status', 'processing')->count()),
            Stat::make('Varian Stok Menipis', ProductVariant::where('is_active', true)->whereColumn('stock', '<=', 'low_stock_threshold')->count()),
        ];
    }
}
