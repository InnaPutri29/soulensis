<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name_id')->label('Produk')->searchable()->weight('bold')
                    ->description(fn ($record) => $record->slug),
                TextColumn::make('correction_type')->label('Koreksi')->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'reading' ? 'Plus' : 'Minus'),
                TextColumn::make('base_price')->label('Harga')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('variants_sum_stock')->label('Total Stok')->sum('variants', 'stock')->sortable(),
                TextColumn::make('variants_count')->label('Varian')->counts('variants'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
