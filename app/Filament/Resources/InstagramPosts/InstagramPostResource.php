<?php

namespace App\Filament\Resources\InstagramPosts;

use App\Filament\Resources\InstagramPosts\Pages\CreateInstagramPost;
use App\Filament\Resources\InstagramPosts\Pages\EditInstagramPost;
use App\Filament\Resources\InstagramPosts\Pages\ListInstagramPosts;
use App\Models\InstagramPost;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Photos for the Instagram grid on Beranda: upload, link to the post, drag to reorder.
 */
class InstagramPostResource extends Resource
{
    protected static ?string $model = InstagramPost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?string $navigationLabel = 'Instagram';

    protected static ?string $modelLabel = 'Foto Instagram';

    protected static ?string $pluralModelLabel = 'Foto Instagram';

    protected static ?string $slug = 'instagram-posts';

    protected static ?int $navigationSort = 12;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')->label('Foto')->required()
                ->image()->imageEditor()->imageAspectRatio('1:1')->automaticallyCropImagesToAspectRatio()
                ->maxSize(4096)->disk('public')->directory('instagram')
                ->helperText('Dipotong persegi (1:1), seperti di grid Instagram.'),
            TextInput::make('url')->label('Link Post Instagram')->url()->maxLength(255)
                ->placeholder('https://www.instagram.com/p/...')
                ->helperText('Opsional. Jika kosong, foto membuka profil Instagram.'),
            TextInput::make('caption')->label('Keterangan singkat (alt text)')->maxLength(150),
            Toggle::make('is_active')->label('Tampilkan di website')->default(true),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('image')->label('Foto')->disk('public')->square()->imageSize(64),
                TextColumn::make('caption')->label('Keterangan')->placeholder('—')->wrap()
                    ->description(fn (InstagramPost $record) => $record->url ? str($record->url)->limit(60) : null),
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
            'index' => ListInstagramPosts::route('/'),
            'create' => CreateInstagramPost::route('/create'),
            'edit' => EditInstagramPost::route('/{record}/edit'),
        ];
    }
}
