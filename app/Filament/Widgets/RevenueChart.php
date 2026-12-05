<?php

namespace App\Filament\Widgets;

use App\Support\SalesStats;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

/**
 * Paid revenue per day, one series (no legend needed: the heading names it).
 */
class RevenueChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Omzet Harian (Lunas)';

    protected ?string $maxHeight = '280px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return ['7' => '7 hari', '30' => '30 hari', '90' => '90 hari'];
    }

    protected function getData(): array
    {
        $series = SalesStats::dailyRevenue((int) ($this->filter ?: 30));

        return [
            'datasets' => [[
                'label' => 'Omzet',
                'data' => array_values($series),
                'borderColor' => '#111111',
                'backgroundColor' => 'rgba(17, 17, 17, 0.06)',
                'borderWidth' => 2,
                'fill' => true,
                'tension' => 0.3,
                'pointRadius' => 0,
                'pointHoverRadius' => 5,
                'pointHitRadius' => 12,
            ]],
            'labels' => array_map(fn (string $date) => Carbon::parse($date)->locale('id')->translatedFormat('j M'), array_keys($series)),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
            {
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (ctx) => 'Rp' + Math.round(ctx.parsed.y).toLocaleString('id-ID') } },
                },
                scales: {
                    x: { grid: { display: false }, ticks: { maxTicksLimit: 10, color: '#737373' } },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: 'rgba(0,0,0,0.06)' },
                        ticks: { color: '#737373', callback: (v) => v >= 1000000 ? 'Rp' + (v / 1000000).toLocaleString('id-ID') + ' jt' : (v >= 1000 ? 'Rp' + (v / 1000) + ' rb' : 'Rp' + v) },
                    },
                },
            }
        JS);
    }
}
