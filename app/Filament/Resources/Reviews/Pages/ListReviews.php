<?php

namespace App\Filament\Resources\Reviews\Pages;

use App\Filament\Resources\Reviews\ReviewResource;
use App\Models\Review;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListReviews extends ListRecords
{
    protected static string $resource = ReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Ulasan'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('Menunggu Persetujuan')
                ->badge(Review::where('is_published', false)->count() ?: null)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_published', false)),
            'published' => Tab::make('Tampil')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_published', true)),
            'all' => Tab::make('Semua'),
        ];
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return Review::where('is_published', false)->exists() ? 'pending' : 'all';
    }
}
