<?php

namespace App\Filament\Resources\DeliveryZoneScheduleResource\Pages;

use App\Filament\Resources\DeliveryZoneScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDeliveryZoneSchedules extends ListRecords
{
    protected static string $resource = DeliveryZoneScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
