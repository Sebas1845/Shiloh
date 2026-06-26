<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BranchResource\Pages;
use App\Models\Branch;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;

class BranchResource extends Resource
{
    protected static ?string $model = Branch::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Sedes';

    protected static ?string $modelLabel = 'Sede';

    protected static ?string $pluralModelLabel = 'Sedes';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    protected static ?string $navigationGroup = 'Administración';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Información de la sede')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nombre')
                                    ->required()
                                    ->maxLength(255),

                                TextInput::make('address')
                                    ->label('Dirección')
                                    ->maxLength(255),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('latitude')
                                    ->label('Latitud')
                                    ->numeric()
                                    ->required()
                                    ->helperText('Coordenada latitud obtenida desde Mapbox.'),

                                TextInput::make('longitude')
                                    ->label('Longitud')
                                    ->numeric()
                                    ->required()
                                    ->helperText('Coordenada longitud obtenida desde Mapbox.'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Sede activa')
                                    ->default(true),

                                Toggle::make('delivery_enabled')
                                    ->label('Domicilios activos')
                                    ->default(true),
                            ]),
                    ]),

                Section::make('Configuración de domicilios')
                    ->description('Define el rango gratuito, el rango máximo y el costo por kilómetros adicionales.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('delivery_free_radius_km')
                                    ->label('Radio gratis en km')
                                    ->numeric()
                                    ->required()
                                    ->default(0)
                                    ->suffix('km')
                                    ->helperText('Ejemplo: 3 km gratis.'),

                                TextInput::make('delivery_max_radius_km')
                                    ->label('Radio máximo en km')
                                    ->numeric()
                                    ->required()
                                    ->default(0)
                                    ->suffix('km')
                                    ->helperText('Ejemplo: hasta 8 km con costo adicional.'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('delivery_extra_km_price')
                                    ->label('Costo por km adicional')
                                    ->numeric()
                                    ->required()
                                    ->default(0)
                                    ->prefix('$')
                                    ->helperText('Ejemplo: 2000 por cada km adicional.'),

                                TextInput::make('delivery_base_price')
                                    ->label('Costo base de domicilio')
                                    ->numeric()
                                    ->required()
                                    ->default(0)
                                    ->prefix('$')
                                    ->helperText('Déjalo en 0 si dentro del rango gratis no se cobra domicilio.'),
                            ]),
                    ]),

                Section::make('Horarios')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TimePicker::make('opens_at')
                                    ->label('Hora de apertura')
                                    ->seconds(false),

                                TimePicker::make('closes_at')
                                    ->label('Hora de cierre')
                                    ->seconds(false),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Sede')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('address')
                    ->label('Dirección')
                    ->searchable()
                    ->limit(35),

                IconColumn::make('is_active')
                    ->label('Activa')
                    ->boolean(),

                IconColumn::make('delivery_enabled')
                    ->label('Domicilios')
                    ->boolean(),

                TextColumn::make('delivery_free_radius_km')
                    ->label('Gratis')
                    ->suffix(' km')
                    ->sortable(),

                TextColumn::make('delivery_max_radius_km')
                    ->label('Máximo')
                    ->suffix(' km')
                    ->sortable(),

                TextColumn::make('delivery_extra_km_price')
                    ->label('Km extra')
                    ->money('COP')
                    ->sortable(),

                TextColumn::make('delivery_base_price')
                    ->label('Base')
                    ->money('COP')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Creada')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Sede activa'),

                TernaryFilter::make('delivery_enabled')
                    ->label('Domicilios activos'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBranches::route('/'),
            'create' => Pages\CreateBranch::route('/create'),
            'edit' => Pages\EditBranch::route('/{record}/edit'),
        ];
    }
}
