<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';
    protected static ?string $title = 'Items';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Producto')->required()->maxLength(160),
            Forms\Components\TextInput::make('qty')->label('Cantidad')->numeric()->minValue(1)->default(1)->required(),
            Forms\Components\TextInput::make('unit_price')->label('Precio unit')->numeric()->prefix('$')->required(),
            Forms\Components\TextInput::make('line_total')->label('Total línea')->numeric()->prefix('$')->required(),
            Forms\Components\Textarea::make('notes')->label('Notas')->rows(2)->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('Producto')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('qty')->label('Cant')->sortable(),
            Tables\Columns\TextColumn::make('unit_price')->label('Unit')->money('COP')->sortable(),
            Tables\Columns\TextColumn::make('line_total')->label('Total')->money('COP')->sortable(),
        ])
        ->headerActions([
            Tables\Actions\CreateAction::make(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }
}