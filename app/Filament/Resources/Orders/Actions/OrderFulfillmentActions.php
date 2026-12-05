<?php

namespace App\Filament\Resources\Orders\Actions;

use App\Models\Order;
use App\Services\CheckoutService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

/**
 * Shared admin actions: "Tandai Dikirim" (with resi) and "Tandai Selesai".
 * Both write an order_status_logs entry so buyers see it on /track-order.
 */
final class OrderFulfillmentActions
{
    public static function ship(): Action
    {
        return Action::make('ship')
            ->label('Tandai Dikirim')
            ->icon(Heroicon::OutlinedTruck)
            ->color('info')
            ->visible(fn (Order $record): bool => $record->payment_status === 'paid' && $record->order_status === 'processing')
            ->schema([
                TextInput::make('tracking_number')
                    ->label('Nomor Resi')
                    ->required()
                    ->maxLength(60),
            ])
            ->modalDescription(fn (Order $record): string => "Kurir: {$record->courier_service}")
            ->action(function (Order $record, array $data): void {
                app(CheckoutService::class)->markAsShipped($record, $data['tracking_number']);

                Notification::make()->title('Pesanan ditandai Dikirim')->success()->send();
            });
    }

    public static function complete(): Action
    {
        return Action::make('complete')
            ->label('Tandai Selesai')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->requiresConfirmation()
            ->visible(fn (Order $record): bool => $record->order_status === 'shipped')
            ->action(function (Order $record): void {
                app(CheckoutService::class)->markAsCompleted($record);

                Notification::make()->title('Pesanan ditandai Selesai')->success()->send();
            });
    }
}
