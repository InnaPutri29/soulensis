<?php

namespace App\Filament\Resources\Reviews\Tables;

use App\Support\EyewearTypes;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reviewer_name')->label('Pengulas')->searchable()->weight('bold')
                    ->description(fn ($record) => EyewearTypes::labels()[$record->eyewear_type] ?? $record->eyewear_type),
                TextColumn::make('product.name_id')->label('Produk')
                    ->formatStateUsing(fn ($record) => $record->product?->shortName('id')),
                TextColumn::make('rating')->label('Rating')->sortable()
                    ->formatStateUsing(fn (int $state) => str_repeat('★', $state).str_repeat('☆', 5 - $state)),
                TextColumn::make('comment_id')->label('Komentar')->limit(70)->wrap()->searchable()
                    ->tooltip(fn ($record) => $record->comment_id),
                IconColumn::make('is_verified')->label('Terverifikasi')->boolean(),
                ToggleColumn::make('is_published')->label('Tampil'),
                TextColumn::make('created_at')->label('Masuk')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('product_id')->label('Produk')->relationship('product', 'name_id'),
                SelectFilter::make('rating')->label('Rating')->options([5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1']),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')->label('Tampilkan')->icon('heroicon-o-eye')
                        ->action(fn (Collection $records) => $records->each->update(['is_published' => true]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('hide')->label('Sembunyikan')->icon('heroicon-o-eye-slash')
                        ->action(fn (Collection $records) => $records->each->update(['is_published' => false]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
