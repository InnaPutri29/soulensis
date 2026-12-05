<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Support\OrderStatusLabels;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Pesanan')->columns(2)->schema([
                    TextEntry::make('order_number')->label('No. Pesanan')->copyable(),
                    TextEntry::make('created_at')->label('Dibuat')->dateTime('d M Y H:i'),
                    TextEntry::make('payment_status')->label('Pembayaran')->badge()
                        ->formatStateUsing(fn (?string $state) => OrderStatusLabels::payment($state))
                        ->color(fn (?string $state) => OrderStatusLabels::color($state)),
                    TextEntry::make('order_status')->label('Status')->badge()
                        ->formatStateUsing(fn (?string $state) => OrderStatusLabels::order($state))
                        ->color(fn (?string $state) => OrderStatusLabels::color($state)),
                    TextEntry::make('payment_method')->label('Metode Bayar')->placeholder('-'),
                    TextEntry::make('paid_at')->label('Dibayar')->dateTime('d M Y H:i')->placeholder('-'),
                ]),
                Section::make('Pembeli & Pengiriman')->columns(2)->schema([
                    TextEntry::make('customer_name')->label('Nama'),
                    TextEntry::make('customer_phone')->label('No. HP')->copyable(),
                    TextEntry::make('customer_email')->label('Email')->copyable(),
                    TextEntry::make('city_name')->label('Kota')
                        ->formatStateUsing(fn ($state, $record) => "{$state}, {$record->province_name} {$record->postal_code}"),
                    TextEntry::make('shipping_address')->label('Alamat')->columnSpanFull(),
                    TextEntry::make('courier_service')->label('Kurir')
                        ->formatStateUsing(fn ($state, $record) => trim("{$record->courier_code} {$state} ({$record->estimated_delivery})")),
                    TextEntry::make('tracking_number')->label('Nomor Resi')->copyable()->placeholder('Belum diisi'),
                    TextEntry::make('notes')->label('Catatan')->placeholder('-')->columnSpanFull(),
                ]),
                Section::make('Item')->columnSpanFull()->schema([
                    RepeatableEntry::make('items')->hiddenLabel()->columns(4)->schema([
                        TextEntry::make('product_name')->label('Produk'),
                        TextEntry::make('left_diopter_label')->label('Kiri (OS) / Kanan (OD)')
                            ->formatStateUsing(fn ($state, $record) => "{$state} / {$record->right_diopter_label}"),
                        TextEntry::make('quantity')->label('Qty'),
                        TextEntry::make('total_price')->label('Subtotal')->money('IDR', locale: 'id'),
                    ]),
                ]),
                Section::make('Rincian Biaya')->columns(4)->columnSpanFull()->schema([
                    TextEntry::make('subtotal')->money('IDR', locale: 'id'),
                    TextEntry::make('discount_amount')->label('Diskon')->money('IDR', locale: 'id')
                        ->helperText(fn ($record) => $record->voucher_code),
                    TextEntry::make('shipping_cost')->label('Ongkir')->money('IDR', locale: 'id'),
                    TextEntry::make('total_amount')->label('Total')->money('IDR', locale: 'id')->weight('bold'),
                ]),
                Section::make('Riwayat Status')->columnSpanFull()->schema([
                    RepeatableEntry::make('statusLogs')->hiddenLabel()->columns(3)->schema([
                        TextEntry::make('created_at')->label('Waktu')->dateTime('d M Y H:i'),
                        TextEntry::make('title_id')->label('Status'),
                        TextEntry::make('description_id')->label('Keterangan'),
                    ]),
                ]),
            ]);
    }
}
