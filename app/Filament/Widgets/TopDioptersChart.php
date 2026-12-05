<?php

namespace App\Filament\Widgets;

use App\Support\SalesStats;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

/**
 * Best-selling diopters (pieces), to know which powers to restock first.
 */
class TopDioptersChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Dioptri Terlaris (keping)';

    protected ?string $description = 'Dari pesanan lunas. Prioritaskan restok ukuran ini.';

    protected ?string $maxHeight = '300px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return ['30' => '30 hari', '90' => '90 hari', '365' => '1 tahun'];
    }

    protected function getData(): array
    {
        $counts = SalesStats::piecesPerDiopter((int) ($this->filter ?: 30));

        return [
            'datasets' => [[
                'label' => 'Keping terjual',
                'data' => array_values($counts),
                'backgroundColor' => '#262626',
                'hoverBackgroundColor' => '#000000',
                'borderWidth' => 0,
                'borderRadius' => 4,
                'borderSkipped' => 'start',
                'maxBarThickness' => 22,
            ]],
            'labels' => array_map('strval', array_keys($counts)),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
            {
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, border: { display: false }, grid: { color: 'rgba(0,0,0,0.06)' }, ticks: { precision: 0, color: '#737373' } },
                    y: { grid: { display: false }, ticks: { color: '#404040' } },
                },
            }
        JS);
    }
}
