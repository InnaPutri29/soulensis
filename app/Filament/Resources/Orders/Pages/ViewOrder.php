<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Actions\OrderFulfillmentActions;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            OrderFulfillmentActions::ship(),
            OrderFulfillmentActions::complete(),
            EditAction::make()->label('Ubah Kontak/Alamat'),
        ];
    }
}
