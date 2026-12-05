<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

/**
 * Admin may only correct contact/address details; amounts and statuses change
 * through checkout, payment webhook, and the fulfillment actions.
 */
class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_name')->label('Nama')->required()->maxLength(120),
                TextInput::make('customer_phone')->label('No. HP')->tel()->required()->maxLength(30),
                TextInput::make('customer_email')->label('Email')->email()->required()->maxLength(120),
                TextInput::make('postal_code')->label('Kode Pos')->maxLength(10),
                Textarea::make('shipping_address')->label('Alamat')->required()->columnSpanFull(),
                Textarea::make('notes')->label('Catatan')->columnSpanFull(),
            ]);
    }
}
