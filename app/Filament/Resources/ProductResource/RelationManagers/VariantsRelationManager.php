<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class VariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';
    protected static ?string $title = 'Variantes';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Nombre')->required()->maxLength(120),
            Forms\Components\TextInput::make('price_delta')->label('Delta precio (+/-)')->numeric()->prefix('$')->default(0)->required(),
            Forms\Components\TextInput::make('sort_order')->label('Orden')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->label('Activa')->default(true),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('Variante')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('price_delta')->label('Delta')->money('COP')->sortable(),
            Tables\Columns\IconColumn::make('is_active')->label('Activa')->boolean()->sortable(),
            Tables\Columns\TextColumn::make('sort_order')->label('Orden')->sortable(),
            Tables\Columns\TextColumn::make('updated_at')->label('Actualizado')->since()->sortable(),
        ])
        ->defaultSort('sort_order')
        ->headerActions([Tables\Actions\CreateAction::make()])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }
}