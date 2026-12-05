<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Models\Faq;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * FAQ shown on Beranda: add, edit, drag to reorder, hide or delete.
 */
class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?string $modelLabel = 'FAQ';

    protected static ?string $pluralModelLabel = 'FAQ';

    protected static ?int $navigationSort = 11;

    protected static ?string $recordTitleAttribute = 'question_id';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Bahasa Indonesia')->schema([
                TextInput::make('question_id')->label('Pertanyaan')->required()->maxLength(255),
                Textarea::make('answer_id')->label('Jawaban')->required()->rows(4),
            ]),
            Section::make('English (opsional)')->description('Jika kosong, versi bahasa Inggris memakai teks bahasa Indonesia.')->schema([
                TextInput::make('question_en')->label('Question')->maxLength(255),
                Textarea::make('answer_en')->label('Answer')->rows(4),
            ]),
            Toggle::make('is_active')->label('Tampilkan di website')->default(true),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('question_id')->label('Pertanyaan')->wrap()->weight('bold')->searchable()
                    ->description(fn (Faq $record) => str($record->answer_id)->limit(110)),
                ToggleColumn::make('is_active')->label('Tampil'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFaqs::route('/'),
            'create' => CreateFaq::route('/create'),
            'edit' => EditFaq::route('/{record}/edit'),
        ];
    }
}
