<?php

namespace App\Filament\Resources\StoreLocationPolicyResource\Pages;

use App\Filament\Resources\StoreLocationPolicyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStoreLocationPolicy extends EditRecord
{
    protected static string $resource = StoreLocationPolicyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
