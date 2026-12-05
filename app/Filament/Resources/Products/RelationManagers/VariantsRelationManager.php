<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Stock & price per diopter piece (OS/OD). Stock is editable inline in the table.
 * Variants are deactivated rather than deleted so order history stays intact.
 */
class VariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';

    protected static ?string $title = 'Varian Dioptri & Stok';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('diopter_label')->label('Label Dioptri')->required()->placeholder('-1.50 / +2.00')
                    ->regex('/^[+-]\d+\.\d{2}$/')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set) => is_numeric($state) ? $set('diopter_value', (float) $state) : null),
                TextInput::make('diopter_value')->label('Nilai Dioptri')->required()->numeric()->step(0.25),
                TextInput::make('sku')->label('SKU')->required()->unique(ignoreRecord: true)->placeholder('SL-CO-CX263001'),
                TextInput::make('stock')->label('Stok (keping)')->required()->numeric()->integer()->minValue(0)->default(0),
                TextInput::make('low_stock_threshold')->label('Batas Stok Menipis')->required()->numeric()->integer()->minValue(0)->default(5),
                TextInput::make('price_adjustment')->label('Penyesuaian Harga')->numeric()->default(0)->prefix('Rp'),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('diopter_label')
            ->defaultSort('diopter_value')
            ->paginated(false)
            ->columns([
                TextColumn::make('diopter_label')->label('Dioptri')->weight('bold'),
                TextColumn::make('sku')->label('SKU')->searchable()->copyable(),
                TextInputColumn::make('stock')->label('Stok')->type('number')
                    ->rules(['required', 'integer', 'min:0'])->width('120px'),
                TextColumn::make('low_stock_threshold')->label('Batas')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('stock_status')->label('Status')->badge()
                    ->state(fn ($record) => $record->stock < 1 ? 'Habis' : ($record->isLowStock() ? 'Menipis' : 'Aman'))
                    ->color(fn (string $state) => match ($state) { 'Habis' => 'danger', 'Menipis' => 'warning', default => 'success' }),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([
                Filter::make('low_stock')->label('Stok menipis')
                    ->query(fn (Builder $query) => $query->whereColumn('stock', '<=', 'low_stock_threshold')),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Varian'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('restock')->label('Tambah stok')
                        ->schema([TextInput::make('amount')->label('Jumlah keping')->numeric()->integer()->minValue(1)->required()])
                        ->action(fn (Collection $records, array $data) => $records->each->increment('stock', (int) $data['amount']))
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }
}
