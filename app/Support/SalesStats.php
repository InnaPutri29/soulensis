<?php

namespace App\Support;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Sales figures for the admin dashboard. Grouping happens in PHP so it works on MySQL and SQLite alike.
 */
class SalesStats
{
    /**
     * Paid revenue per day (Asia/Jakarta days), oldest first, zero-filled.
     *
     * @return array<string, float> 'Y-m-d' => revenue
     */
    public static function dailyRevenue(int $days): array
    {
        $tz = 'Asia/Jakarta';
        $start = Carbon::now($tz)->subDays($days - 1)->startOfDay();

        $totals = Order::where('payment_status', 'paid')
            ->where('paid_at', '>=', $start->copy()->utc())
            ->get(['paid_at', 'total_amount'])
            ->groupBy(fn (Order $order) => $order->paid_at->copy()->setTimezone($tz)->toDateString())
            ->map(fn (Collection $orders) => (float) $orders->sum('total_amount'));

        $series = [];
        for ($day = $start->copy(); $day->lte(Carbon::now($tz)); $day->addDay()) {
            $series[$day->toDateString()] = $totals[$day->toDateString()] ?? 0.0;
        }

        return $series;
    }

    public static function revenueBetween(Carbon $from, Carbon $to): float
    {
        return (float) Order::where('payment_status', 'paid')
            ->whereBetween('paid_at', [$from->copy()->utc(), $to->copy()->utc()])
            ->sum('total_amount');
    }

    /**
     * Pieces sold per diopter in paid orders (a pair with the same power counts 2 pieces of it).
     *
     * @return array<string, int> diopter label => pieces, most sold first
     */
    public static function piecesPerDiopter(int $days, int $limit = 12): array
    {
        $counts = [];

        OrderItem::whereHas('order', fn ($query) => $query->where('payment_status', 'paid')->where('paid_at', '>=', now()->subDays($days)))
            ->get(['left_diopter_label', 'right_diopter_label', 'quantity'])
            ->each(function (OrderItem $item) use (&$counts) {
                foreach ([$item->left_diopter_label, $item->right_diopter_label] as $label) {
                    if (filled($label)) {
                        $counts[$label] = ($counts[$label] ?? 0) + (int) $item->quantity;
                    }
                }
            });

        arsort($counts);

        return array_slice($counts, 0, $limit, true);
    }

    public static function rupiah(float $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }
}
