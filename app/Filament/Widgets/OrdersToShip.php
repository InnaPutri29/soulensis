<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * Paid orders still waiting to be packed and shipped, oldest first.
 */
class OrdersToShip extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Perlu Dikemas & Dikirim')
            ->description('Pesanan lunas, paling lama dibayar di atas. Klik untuk input resi.')
            ->query(fn (): Builder => Order::query()
                ->withCount('items')
                ->where('payment_status', 'paid')
                ->where('order_status', 'processing')
                ->orderBy('paid_at'))
            ->columns([
                TextColumn::make('order_number')->label('No. Pesanan')->weight('bold')->copyable(),
                TextColumn::make('paid_at')->label('Dibayar')->since()->sortable(),
                TextColumn::make('customer_name')->label('Pembeli')->description(fn (Order $record) => $record->city_name),
                TextColumn::make('items_count')->label('Item')->suffix(' produk'),
                TextColumn::make('courier_service')->label('Kurir'),
                TextColumn::make('total_amount')->label('Total')->money('IDR', locale: 'id'),
            ])
            ->recordUrl(fn (Order $record) => OrderResource::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('Semua pesanan sudah dikirim')
            ->emptyStateDescription('Pesanan lunas baru akan muncul di sini.')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
