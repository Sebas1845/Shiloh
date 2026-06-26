<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PromotionResource\Pages;
use App\Models\Promotion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PromotionResource extends Resource
{
    protected static ?string $model = Promotion::class;

    protected static ?string $navigationIcon = 'heroicon-o-bolt';
    protected static ?string $navigationGroup = 'Marketing';
    protected static ?string $navigationLabel = 'Promociones';
    protected static ?int $navigationSort = 20;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Promoción')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nombre')
                        ->required()
                        ->maxLength(140),

                    Forms\Components\TextInput::make('code')
                        ->label('Cupón (opcional)')
                        ->maxLength(60)
                        ->helperText('Si quieres aplicar por código: SHILOH10, etc.'),

                    Forms\Components\Textarea::make('description')
                        ->label('Descripción')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Reglas')
                ->schema([
                    Forms\Components\Select::make('type')
                        ->label('Tipo')
                        ->options([
                            'percent' => 'Porcentaje',
                            'fixed' => 'Monto fijo',
                        ])
                        ->required()
                        ->default('percent'),

                    Forms\Components\TextInput::make('value')
                        ->label('Valor')
                        ->numeric()
                        ->required()
                        ->helperText('Si es porcentaje, ej: 10 = 10%.'),

                    Forms\Components\TextInput::make('min_order_total')
                        ->label('Mínimo del pedido')
                        ->numeric()
                        ->prefix('$')
                        ->nullable(),

                    Forms\Components\TextInput::make('max_discount')
                        ->label('Tope de descuento')
                        ->numeric()
                        ->prefix('$')
                        ->nullable(),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Activa')
                        ->default(true),
                ])->columns(2),

            Forms\Components\Section::make('Vigencia')
                ->schema([
                    Forms\Components\DateTimePicker::make('starts_at')->label('Inicio'),
                    Forms\Components\DateTimePicker::make('ends_at')->label('Fin'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('code')->label('Cupón')->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('type')->label('Tipo')->badge()->sortable(),
            Tables\Columns\TextColumn::make('value')->label('Valor')->sortable(),
            Tables\Columns\IconColumn::make('is_active')->label('Activa')->boolean()->sortable(),
            Tables\Columns\TextColumn::make('starts_at')->label('Inicio')->dateTime('Y-m-d H:i')->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('ends_at')->label('Fin')->dateTime('Y-m-d H:i')->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('updated_at')->label('Actualizado')->since()->sortable(),
        ])
        ->defaultSort('updated_at', 'desc')
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPromotions::route('/'),
            'create' => Pages\CreatePromotion::route('/create'),
            'edit' => Pages\EditPromotion::route('/{record}/edit'),
        ];
    }
}