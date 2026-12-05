<?php

namespace App\Filament\Resources\Vouchers\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class VouchersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Kode')->searchable()->copyable()->weight('bold')
                    ->description(fn ($record) => $record->name_id),
                TextColumn::make('value')->label('Diskon')
                    ->formatStateUsing(fn ($state, $record) => $record->type === 'percentage'
                        ? rtrim(rtrim(number_format((float) $state, 2, ',', '.'), '0'), ',').'%'
                        : 'Rp'.number_format((float) $state, 0, ',', '.')),
                TextColumn::make('min_order_amount')->label('Min. Belanja')->money('IDR', locale: 'id'),
                TextColumn::make('used_count')->label('Terpakai')
                    ->formatStateUsing(fn ($state, $record) => $state.' / '.($record->usage_limit ?? '∞')),
                TextColumn::make('expires_at')->label('Berakhir')->dateTime('d M Y')->placeholder('Tanpa batas')->sortable(),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
