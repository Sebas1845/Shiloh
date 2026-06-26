<?php

namespace App\Filament\Resources\DeliveryZoneNeighborhoodResource\Pages;

use App\Filament\Resources\DeliveryZoneNeighborhoodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDeliveryZoneNeighborhoods extends ListRecords
{
    protected static string $resource = DeliveryZoneNeighborhoodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
