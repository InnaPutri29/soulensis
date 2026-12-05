<?php

namespace App\Filament\Widgets;

use App\Models\ProductVariant;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * Dashboard alert listing active diopter variants at or below their low-stock threshold.
 */
class LowStockVariants extends TableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Stok Dioptri Menipis')
            ->query(fn (): Builder => ProductVariant::query()
                ->with('product')
                ->where('is_active', true)
                ->whereColumn('stock', '<=', 'low_stock_threshold')
                ->orderBy('stock'))
            ->emptyStateHeading('Semua stok dioptri aman')
            ->emptyStateDescription('Varian yang stoknya di bawah batas minimum akan muncul di sini.')
            ->emptyStateIcon('heroicon-o-check-circle')
            ->columns([
                TextColumn::make('product.name_id')->label('Produk'),
                TextColumn::make('diopter_label')->label('Dioptri'),
                TextColumn::make('sku')->label('SKU'),
                TextColumn::make('stock')->label('Stok')->badge()->color('danger'),
            ]);
    }
}
