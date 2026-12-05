<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

/**
 * Policy/info pages linked from the footer (terms, privacy, returns, contact).
 */
class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static string|UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?string $navigationLabel = 'Halaman';

    protected static ?string $modelLabel = 'Halaman';

    protected static ?string $pluralModelLabel = 'Halaman';

    protected static ?string $slug = 'pages';

    protected static ?int $navigationSort = 13;

    protected static ?string $recordTitleAttribute = 'title_id';

    public static function form(Schema $schema): Schema
    {
        $toolbar = [['bold', 'italic', 'link'], ['heading'], ['bulletList', 'orderedList'], ['undo', 'redo']];

        return $schema->components([
            TextInput::make('slug')->label('Alamat (URL)')->required()->maxLength(80)
                ->prefix('/halaman/')
                ->unique(ignoreRecord: true)
                ->dehydrateStateUsing(fn (?string $state) => Str::slug((string) $state))
                ->helperText('Huruf kecil dan tanda hubung, misalnya: kebijakan-privasi.'),
            Tabs::make('Bahasa')->tabs([
                Tab::make('Bahasa Indonesia')->schema([
                    TextInput::make('title_id')->label('Judul')->required()->maxLength(120),
                    MarkdownEditor::make('body_id')->label('Isi')->required()->toolbarButtons($toolbar),
                ]),
                Tab::make('English (opsional)')->schema([
                    TextInput::make('title_en')->label('Title')->maxLength(120),
                    MarkdownEditor::make('body_en')->label('Content')->toolbarButtons($toolbar)
                        ->helperText('Jika kosong, versi bahasa Inggris memakai teks bahasa Indonesia.'),
                ]),
            ]),
            Toggle::make('is_active')->label('Tampilkan di website (link di footer)')->default(true),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title_id')->label('Judul')->weight('bold')
                    ->description(fn (Page $record) => '/halaman/'.$record->slug),
                TextColumn::make('updated_at')->label('Diperbarui')->since(),
                ToggleColumn::make('is_active')->label('Tampil'),
            ])
            ->recordActions([
                Action::make('view')->label('Lihat')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Page $record) => route('pages.show', $record->slug))->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
