<?php

namespace App\Filament\Resources;

use App\Models\StoreLocationPolicy;
use App\Models\StoreLocation;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use App\Filament\Resources\StoreLocationPolicyResource\Pages;

class StoreLocationPolicyResource extends Resource
{
    protected static ?string $model = StoreLocationPolicy::class;

    protected static ?string $navigationGroup = 'Sedes';
    protected static ?string $navigationIcon = 'heroicon-o-cog';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([

            Forms\Components\Select::make('store_location_id')
                ->label('Sede')
                ->options(StoreLocation::pluck('name', 'id'))
                ->required(),

            Forms\Components\Toggle::make('allow_delivery'),
            Forms\Components\Toggle::make('allow_pickup'),
            Forms\Components\Toggle::make('allow_dine_in'),

            Forms\Components\TextInput::make('base_delivery_fee')->numeric(),
            Forms\Components\TextInput::make('free_delivery_min_total')->numeric(),
            Forms\Components\TextInput::make('min_order_amount')->numeric(),

            Forms\Components\TextInput::make('max_distance_km')->numeric(),

            Forms\Components\TextInput::make('estimated_delivery_time_min')->numeric(),
            Forms\Components\TextInput::make('estimated_delivery_time_max')->numeric(),

            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStoreLocationPolicies::route('/'),
            'create' => Pages\CreateStoreLocationPolicy::route('/create'),
            'edit' => Pages\EditStoreLocationPolicy::route('/{record}/edit'),
        ];
    }
}