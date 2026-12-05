<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required(),
                TextInput::make('lens_type')
                    ->required(),
                TextInput::make('correction_type')
                    ->required(),
                TextInput::make('name_id')
                    ->required(),
                TextInput::make('name_en')
                    ->required(),
                TextInput::make('tagline_id'),
                TextInput::make('tagline_en'),
                Textarea::make('description_id')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('description_en')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('placement_guide_id')
                    ->columnSpanFull(),
                Textarea::make('placement_guide_en')
                    ->columnSpanFull(),
                TextInput::make('base_price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                Textarea::make('images')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
