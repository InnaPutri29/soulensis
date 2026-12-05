<?php

namespace App\Filament\Resources\Reviews\Schemas;

use App\Support\EyewearTypes;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ulasan')->columns(2)->schema([
                    Select::make('product_id')->label('Produk')->relationship('product', 'name_id')->required()->searchable()->preload(),
                    TextInput::make('reviewer_name')->label('Nama Pengulas')->required()->maxLength(60),
                    Select::make('rating')->label('Rating')->required()->default(5)
                        ->options([5 => '★★★★★ (5)', 4 => '★★★★ (4)', 3 => '★★★ (3)', 2 => '★★ (2)', 1 => '★ (1)']),
                    Select::make('eyewear_type')->label('Dipakai di')->required()->default('glasses')->options(EyewearTypes::labels()),
                    Textarea::make('comment_id')->label('Komentar (ID)')->required()->rows(4)->columnSpanFull(),
                    Textarea::make('comment_en')->label('Comment (EN)')->rows(4)->columnSpanFull()
                        ->helperText('Opsional. Jika kosong, versi bahasa Inggris menampilkan komentar bahasa Indonesia.'),
                ]),
                Section::make('Status')->columns(2)->schema([
                    Toggle::make('is_published')->label('Tampilkan di website')->default(true),
                    Toggle::make('is_verified')->label('Pembeli terverifikasi')->default(false)
                        ->helperText('Otomatis aktif untuk ulasan yang ditulis pembeli dari pesanan selesai.'),
                    TextInput::make('order_number_display')->label('Dari Pesanan')->disabled()->dehydrated(false)
                        ->formatStateUsing(fn ($record) => $record?->order?->order_number)
                        ->visible(fn ($record) => $record?->order_id !== null),
                ]),
            ]);
    }
}
