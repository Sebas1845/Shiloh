<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoreLocationResource\Pages;
use App\Models\StoreLocation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StoreLocationResource extends Resource
{
    protected static ?string $model = StoreLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationGroup = 'Primeros pasos';

    protected static ?string $navigationLabel = 'Locales';

    protected static ?string $modelLabel = 'Local';

    protected static ?string $pluralModelLabel = 'Locales';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Paso 1: Datos principales del local')
                ->description('Escribe los datos básicos del local. La ubicación técnica se guardará automáticamente al confirmar en el mapa.')
                ->schema([
                    Forms\Components\Grid::make(2)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nombre del local')
                                ->placeholder('Ej: SILOH Centro')
                                ->required()
                                ->maxLength(120),

                            Forms\Components\TextInput::make('phone')
                                ->label('Teléfono')
                                ->tel()
                                ->maxLength(30),
                        ]),

                    Forms\Components\TextInput::make('address')
                        ->label('Dirección del local')
                        ->placeholder('Ej: Carrera 14 # 10-20, Armenia')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull()
                        ->helperText('Escribe la dirección y luego usa el botón “Buscar en mapa”.'),

                    Forms\Components\Grid::make(2)
                        ->schema([
                            Forms\Components\TextInput::make('city')
                                ->label('Ciudad')
                                ->default('Armenia')
                                ->required()
                                ->maxLength(120),

                            Forms\Components\TextInput::make('state')
                                ->label('Departamento')
                                ->default('Quindío')
                                ->maxLength(120),
                        ]),

                    Forms\Components\ViewField::make('map_picker')
                        ->label('Confirmar ubicación')
                        ->view('filament.components.mapbox-picker')
                        ->dehydrated(false)
                        ->columnSpanFull(),

                    Forms\Components\Hidden::make('latitude')
                        ->required(),

                    Forms\Components\Hidden::make('longitude')
                        ->required(),

                    Forms\Components\Hidden::make('country_code')
                        ->default('CO'),
                ]),

            Forms\Components\Section::make('Paso 2: Domicilios')
                ->description('Define si este local tendrá domicilios y hasta qué distancia puede atender.')
                ->schema([
                    Forms\Components\Toggle::make('delivery_enabled')
                        ->label('¿Este local maneja domicilios?')
                        ->helperText('Si lo desactivas, el local funcionará sin configuración de domicilio.')
                        ->default(false)
                        ->live(),

                    Forms\Components\Placeholder::make('delivery_disabled_info')
                        ->label('')
                        ->content('Este local no manejará domicilios. Puedes continuar sin configurar rangos.')
                        ->visible(fn(Forms\Get $get): bool => ! (bool) $get('delivery_enabled')),

                    Forms\Components\Grid::make(2)
                        ->visible(fn(Forms\Get $get): bool => (bool) $get('delivery_enabled'))
                        ->schema([
                            Forms\Components\TextInput::make('delivery_free_radius_km')
                                ->label('Radio gratis')
                                ->numeric()
                                ->default(0)
                                ->suffix('km')
                                ->required(fn(Forms\Get $get): bool => (bool) $get('delivery_enabled'))
                                ->live(onBlur: true)
                                ->helperText('Ejemplo: 3 km gratis.'),

                            Forms\Components\TextInput::make('delivery_max_radius_km')
                                ->label('Radio máximo')
                                ->numeric()
                                ->default(0)
                                ->suffix('km')
                                ->required(fn(Forms\Get $get): bool => (bool) $get('delivery_enabled'))
                                ->live(onBlur: true)
                                ->helperText('Ejemplo: máximo 8 km.'),
                        ]),

                    Forms\Components\Grid::make(2)
                        ->visible(fn(Forms\Get $get): bool => (bool) $get('delivery_enabled'))
                        ->schema([
                            Forms\Components\TextInput::make('delivery_extra_km_price')
                                ->label('Costo por km adicional')
                                ->numeric()
                                ->default(0)
                                ->prefix('$')
                                ->required(fn(Forms\Get $get): bool => (bool) $get('delivery_enabled'))
                                ->helperText('Ejemplo: 2000 por cada km adicional.'),

                            Forms\Components\TextInput::make('delivery_base_price')
                                ->label('Costo base')
                                ->numeric()
                                ->default(0)
                                ->prefix('$')
                                ->helperText('Déjalo en 0 si dentro del rango gratis no se cobra domicilio.'),
                        ]),

                    Forms\Components\ViewField::make('delivery_range_preview')
                        ->label('Vista del rango de domicilio')
                        ->view('filament.components.delivery-range-preview')
                        ->dehydrated(false)
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Paso 3: Horarios básicos')
                ->description('Define el horario general de atención del local.')
                ->schema([
                    Forms\Components\Grid::make(2)
                        ->schema([
                            Forms\Components\TimePicker::make('opens_at')
                                ->label('Hora de apertura')
                                ->seconds(false),

                            Forms\Components\TimePicker::make('closes_at')
                                ->label('Hora de cierre')
                                ->seconds(false),
                        ]),
                ]),

            Forms\Components\Section::make('Estado del local')
                ->schema([
                    Forms\Components\Grid::make(2)
                        ->schema([
                            Forms\Components\Toggle::make('is_main')
                                ->label('Local principal')
                                ->default(false),

                            Forms\Components\Toggle::make('is_active')
                                ->label('Local activo')
                                ->default(true),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateHeading('Aún no tienes locales')
            ->emptyStateDescription('Crea tu primer local para empezar a configurar SILOH.')
            ->emptyStateIcon('heroicon-o-map-pin')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Local')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('city')
                    ->label('Ciudad')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('address')
                    ->label('Dirección')
                    ->limit(40)
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean(),

                Tables\Columns\IconColumn::make('delivery_enabled')
                    ->label('Domicilios')
                    ->boolean(),

                Tables\Columns\TextColumn::make('delivery_free_radius_km')
                    ->label('Gratis')
                    ->suffix(' km')
                    ->sortable(),

                Tables\Columns\TextColumn::make('delivery_max_radius_km')
                    ->label('Máximo')
                    ->suffix(' km')
                    ->sortable(),

                Tables\Columns\TextColumn::make('delivery_extra_km_price')
                    ->label('Km adicional')
                    ->money('COP')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Editar'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStoreLocations::route('/'),
            'create' => Pages\CreateStoreLocation::route('/create'),
            'edit' => Pages\EditStoreLocation::route('/{record}/edit'),
        ];
    }
}
