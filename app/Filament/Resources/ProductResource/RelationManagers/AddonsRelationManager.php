<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AddonsRelationManager extends RelationManager
{
    protected static string $relationship = 'addons';
    protected static ?string $title = 'Extras permitidos';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('pivot.max_qty')
                ->label('Máx. cantidad')
                ->numeric()
                ->minValue(0)
                ->default(10)
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('Extra')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('price')->label('Precio')->money('COP')->sortable(),
            Tables\Columns\TextColumn::make('pivot.max_qty')->label('Máx')->sortable(),
            Tables\Columns\IconColumn::make('is_active')->label('Activo')->boolean()->sortable(),
        ])
        ->headerActions([
            Tables\Actions\AttachAction::make()
                ->label('Agregar extra')
                ->preloadRecordSelect()
                ->recordSelectSearchColumns(['name', 'code'])
                ->form([
                    Forms\Components\TextInput::make('max_qty')->label('Máx. cantidad')->numeric()->minValue(0)->default(10)->required(),
                ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make()
                ->form([
                    Forms\Components\TextInput::make('pivot.max_qty')->label('Máx. cantidad')->numeric()->minValue(0)->default(10)->required(),
                ]),
            Tables\Actions\DetachAction::make()->label('Quitar'),
        ]);
    }
}