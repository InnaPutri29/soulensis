<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('order_number'),
                TextEntry::make('user.name')
                    ->label('User')
                    ->placeholder('-'),
                TextEntry::make('voucher.id')
                    ->label('Voucher')
                    ->placeholder('-'),
                TextEntry::make('voucher_code')
                    ->placeholder('-'),
                TextEntry::make('customer_name'),
                TextEntry::make('customer_phone'),
                TextEntry::make('customer_email'),
                TextEntry::make('shipping_address')
                    ->columnSpanFull(),
                TextEntry::make('province_name'),
                TextEntry::make('city_name'),
                TextEntry::make('city_code'),
                TextEntry::make('postal_code')
                    ->placeholder('-'),
                TextEntry::make('courier_code')
                    ->placeholder('-'),
                TextEntry::make('courier_service')
                    ->placeholder('-'),
                TextEntry::make('estimated_delivery')
                    ->placeholder('-'),
                TextEntry::make('shipping_cost')
                    ->money(),
                TextEntry::make('subtotal')
                    ->numeric(),
                TextEntry::make('discount_amount')
                    ->numeric(),
                TextEntry::make('total_amount')
                    ->numeric(),
                TextEntry::make('payment_method')
                    ->placeholder('-'),
                TextEntry::make('payment_status'),
                TextEntry::make('order_status'),
                TextEntry::make('payment_url')
                    ->placeholder('-'),
                TextEntry::make('tracking_number')
                    ->placeholder('-'),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('paid_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('shipped_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('completed_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
