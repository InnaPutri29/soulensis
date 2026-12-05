<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * Products ranked by pairs sold and revenue in paid orders of the last 30 days.
 */
class TopProducts extends TableWidget
{
    protected static ?int $sort = 4;

    public function table(Table $table): Table
    {
        $paidItems = fn () => OrderItem::query()
            ->whereColumn('order_items.product_id', 'products.id')
            ->whereHas('order', fn ($query) => $query->where('payment_status', 'paid')->where('paid_at', '>=', now()->subDays(30)));

        return $table
            ->heading('Produk Terlaris (30 hari)')
            ->query(fn (): Builder => Product::query()
                ->addSelect([
                    'pairs_sold' => $paidItems()->selectRaw('COALESCE(SUM(quantity), 0)'),
                    'revenue' => $paidItems()->selectRaw('COALESCE(SUM(total_price), 0)'),
                ])
                ->orderByDesc('pairs_sold'))
            ->columns([
                TextColumn::make('name_id')->label('Produk')->formatStateUsing(fn (Product $record) => $record->shortName('id'))
                    ->description(fn (Product $record) => $record->correction_type === 'reading' ? 'Plus / Baca' : 'Minus'),
                TextColumn::make('pairs_sold')->label('Terjual')->suffix(' pasang')->alignEnd(),
                TextColumn::make('revenue')->label('Omzet')->money('IDR', locale: 'id')->alignEnd(),
            ])
            ->paginated(false);
    }
}
