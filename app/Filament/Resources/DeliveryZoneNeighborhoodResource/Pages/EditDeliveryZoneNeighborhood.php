<?php

namespace App\Filament\Resources\DeliveryZoneNeighborhoodResource\Pages;

use App\Filament\Resources\DeliveryZoneNeighborhoodResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDeliveryZoneNeighborhood extends EditRecord
{
    protected static string $resource = DeliveryZoneNeighborhoodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
