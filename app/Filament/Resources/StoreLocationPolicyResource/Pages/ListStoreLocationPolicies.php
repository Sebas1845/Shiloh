<?php

namespace App\Filament\Resources\StoreLocationPolicyResource\Pages;

use App\Filament\Resources\StoreLocationPolicyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStoreLocationPolicies extends ListRecords
{
    protected static string $resource = StoreLocationPolicyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
