<?php

namespace App\Filament\Resources\Vouchers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VoucherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kode Promo')->columns(2)->schema([
                    TextInput::make('code')->label('Kode')->required()->unique(ignoreRecord: true)->maxLength(50)
                        ->dehydrateStateUsing(fn (string $state) => strtoupper(trim($state))),
                    Toggle::make('is_active')->label('Aktif')->default(true),
                    TextInput::make('name_id')->label('Nama (ID)')->required(),
                    TextInput::make('name_en')->label('Name (EN)')->required(),
                ]),
                Section::make('Diskon')->columns(2)->schema([
                    Select::make('type')->label('Tipe')->required()->live()->options([
                        'percentage' => 'Persentase (%)',
                        'fixed' => 'Nominal Tetap (Rp)',
                    ])->default('percentage'),
                    TextInput::make('value')->label('Nilai')->required()->numeric()->minValue(0)
                        ->prefix(fn ($get) => $get('type') === 'fixed' ? 'Rp' : null)
                        ->suffix(fn ($get) => $get('type') === 'percentage' ? '%' : null)
                        ->maxValue(fn ($get) => $get('type') === 'percentage' ? 100 : null),
                    TextInput::make('min_order_amount')->label('Minimum Belanja')->required()->numeric()->minValue(0)->default(0)->prefix('Rp'),
                    TextInput::make('max_discount_amount')->label('Maksimal Potongan')->numeric()->minValue(0)->prefix('Rp')
                        ->visible(fn ($get) => $get('type') === 'percentage'),
                ]),
                Section::make('Kuota & Masa Berlaku')->columns(2)->schema([
                    TextInput::make('usage_limit')->label('Kuota Pemakaian')->numeric()->integer()->minValue(1)->helperText('Kosongkan untuk tanpa batas.'),
                    TextInput::make('used_count')->label('Sudah Dipakai')->numeric()->default(0)->disabled()->dehydrated(false),
                    DateTimePicker::make('starts_at')->label('Mulai'),
                    DateTimePicker::make('expires_at')->label('Berakhir')->after('starts_at'),
                ]),
            ]);
    }
}
