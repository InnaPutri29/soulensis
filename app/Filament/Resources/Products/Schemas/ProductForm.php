<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Data Produk')->columns(2)->schema([
                    TextInput::make('name_id')->label('Nama (ID)')->required()->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, $set, $get) => $get('slug') ? null : $set('slug', Str::slug($state))),
                    TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                    Select::make('lens_type')->label('Tipe Lensa')->required()->options([
                        'classic_oval' => 'Classic Oval',
                        'extended_size' => 'Extended Size',
                        'half_moon' => 'Half-Moon Reading',
                    ]),
                    Select::make('correction_type')->label('Jenis Koreksi')->required()->options([
                        'myopia' => 'Minus / Rabun Jauh',
                        'reading' => 'Plus / Baca',
                    ]),
                    TextInput::make('base_price')->label('Harga per Pasang')->required()->numeric()->minValue(0)->prefix('Rp'),
                    TextInput::make('sort_order')->label('Urutan')->required()->numeric()->default(0),
                    Toggle::make('is_active')->label('Tampilkan di toko')->default(true),
                ]),
                Section::make('Foto')->schema([
                    FileUpload::make('images')->label('Foto Produk')
                        ->image()->multiple()->reorderable()->maxFiles(8)->maxSize(4096)
                        ->disk('public')->directory('products')
                        ->helperText('Foto pertama dipakai sebagai gambar utama.'),
                ]),
                Tabs::make('Konten Dwibahasa')->tabs([
                    Tab::make('Bahasa Indonesia')->schema([
                        TextInput::make('tagline_id')->label('Tagline'),
                        Textarea::make('description_id')->label('Deskripsi')->required()->rows(4),
                        Textarea::make('placement_guide_id')->label('Panduan Posisi Pemasangan')->rows(3),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('name_en')->label('Name')->required()->maxLength(255),
                        TextInput::make('tagline_en')->label('Tagline'),
                        Textarea::make('description_en')->label('Description')->required()->rows(4),
                        Textarea::make('placement_guide_en')->label('Placement Guide')->rows(3),
                    ]),
                ]),
            ]);
    }
}
