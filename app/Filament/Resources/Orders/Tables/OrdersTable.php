<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Filament\Resources\Orders\Actions\OrderFulfillmentActions;
use App\Support\OrderStatusLabels;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')->label('No. Pesanan')->searchable()->copyable()->weight('bold'),
                TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('customer_name')->label('Pembeli')->searchable()
                    ->description(fn ($record) => $record->customer_phone),
                TextColumn::make('city_name')->label('Kota')->toggleable(),
                TextColumn::make('total_amount')->label('Total')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('payment_status')->label('Pembayaran')->badge()
                    ->formatStateUsing(fn (?string $state) => OrderStatusLabels::payment($state))
                    ->color(fn (?string $state) => OrderStatusLabels::color($state)),
                TextColumn::make('order_status')->label('Status')->badge()
                    ->formatStateUsing(fn (?string $state) => OrderStatusLabels::order($state))
                    ->color(fn (?string $state) => OrderStatusLabels::color($state)),
                TextColumn::make('courier_service')->label('Kurir')->toggleable(),
                TextColumn::make('tracking_number')->label('Resi')->searchable()->copyable()->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('payment_status')->label('Pembayaran')->options(OrderStatusLabels::PAYMENT),
                SelectFilter::make('order_status')->label('Status Pesanan')->options(OrderStatusLabels::ORDER),
            ])
            ->recordActions([
                OrderFulfillmentActions::ship(),
                OrderFulfillmentActions::complete(),
                ViewAction::make(),
            ]);
    }
}
