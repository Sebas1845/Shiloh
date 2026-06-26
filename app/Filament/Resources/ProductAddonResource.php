<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductAddonResource\Pages;
use App\Models\ProductAddon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductAddonResource extends Resource
{
    protected static ?string $model = ProductAddon::class;

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';
    protected static ?string $navigationGroup = 'Catálogo';
    protected static ?string $navigationLabel = 'Extras';
    protected static ?int $navigationSort = 30;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nombre')
                ->required()
                ->maxLength(120),

            Forms\Components\TextInput::make('code')
                ->label('Código')
                ->required()
                ->maxLength(80)
                ->helperText('Ej: extra_queso, extra_tocineta'),

            Forms\Components\TextInput::make('price')
                ->label('Precio')
                ->numeric()
                ->prefix('$')
                ->default(0)
                ->required(),

            Forms\Components\TextInput::make('sort_order')
                ->label('Orden')
                ->numeric()
                ->default(0),

            Forms\Components\Toggle::make('is_active')
                ->label('Activo')
                ->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('code')->label('Código')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('price')->label('Precio')->money('COP')->sortable(),
            Tables\Columns\IconColumn::make('is_active')->label('Activo')->boolean()->sortable(),
            Tables\Columns\TextColumn::make('sort_order')->label('Orden')->sortable(),
            Tables\Columns\TextColumn::make('updated_at')->label('Actualizado')->since()->sortable(),
        ])
        ->defaultSort('sort_order')
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductAddons::route('/'),
            'create' => Pages\CreateProductAddon::route('/create'),
            'edit' => Pages\EditProductAddon::route('/{record}/edit'),
        ];
    }
}