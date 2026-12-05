<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Reviews\ReviewResource;
use App\Models\Order;
use App\Models\Review;
use App\Support\SalesStats;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

/**
 * Dashboard headline numbers: revenue today and this month, orders to pack, unpaid orders, reviews to check.
 */
class StoreStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '60s';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $now = Carbon::now('Asia/Jakarta');
        $today = SalesStats::revenueBetween($now->copy()->startOfDay(), $now);
        $yesterday = SalesStats::revenueBetween($now->copy()->subDay()->startOfDay(), $now->copy()->subDay());
        $month = SalesStats::revenueBetween($now->copy()->startOfMonth(), $now);
        $lastMonth = SalesStats::revenueBetween($now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow());
        $daily = SalesStats::dailyRevenue(14);

        $toShip = Order::where('payment_status', 'paid')->where('order_status', 'processing')->count();
        $unpaid = Order::where('payment_status', 'pending')->where('order_status', 'awaiting_payment')->count();
        $pendingReviews = Review::where('is_published', false)->count();

        return [
            Stat::make('Omzet Hari Ini', SalesStats::rupiah($today))
                ->description($this->compare($today, $yesterday, 'kemarin'))
                ->descriptionIcon($today >= $yesterday ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown)
                ->color($today >= $yesterday ? 'success' : 'gray')
                ->chart(array_values($daily)),
            Stat::make('Omzet Bulan Ini', SalesStats::rupiah($month))
                ->description($this->compare($month, $lastMonth, 'bulan lalu'))
                ->descriptionIcon($month >= $lastMonth ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown)
                ->color($month >= $lastMonth ? 'success' : 'gray'),
            Stat::make('Perlu Dikemas & Dikirim', $toShip)
                ->description($unpaid > 0 ? "{$unpaid} pesanan menunggu pembayaran" : 'Tidak ada yang menunggu pembayaran')
                ->descriptionIcon(Heroicon::OutlinedTruck)
                ->color($toShip > 0 ? 'warning' : 'gray')
                ->url(OrderResource::getUrl('index')),
            Stat::make('Ulasan Menunggu Dicek', $pendingReviews)
                ->description($pendingReviews > 0 ? 'Tampilkan atau sembunyikan' : 'Semua sudah dicek')
                ->descriptionIcon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                ->color($pendingReviews > 0 ? 'warning' : 'gray')
                ->url(ReviewResource::getUrl('index')),
        ];
    }

    /**
     * "+12% dari kemarin" (compared up to the same hour / day of month), or "Kemarin: Rp0".
     */
    private function compare(float $current, float $previous, string $against): string
    {
        if ($previous <= 0) {
            return ucfirst($against).': Rp0';
        }

        $change = (int) round(($current - $previous) / $previous * 100);

        return ($change >= 0 ? "+{$change}%" : "{$change}%")." dari {$against}";
    }
}
