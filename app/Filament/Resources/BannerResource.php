<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// Si tienes el plugin de Spatie para Filament:
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Marketing';
    protected static ?string $navigationLabel = 'Banners';
    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Contenido')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Título')
                        ->maxLength(140),

                    Forms\Components\TextInput::make('subtitle')
                        ->label('Subtítulo')
                        ->maxLength(220),

                    Forms\Components\TextInput::make('link_url')
                        ->label('URL')
                        ->url()
                        ->maxLength(255)
                        ->helperText('Opcional. Si el banner lleva a una página o promoción.'),

                    Forms\Components\TextInput::make('sort_order')
                        ->label('Orden')
                        ->numeric()
                        ->default(0),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Activo')
                        ->default(true),
                ])->columns(2),

            Forms\Components\Section::make('Vigencia')
                ->schema([
                    Forms\Components\DateTimePicker::make('starts_at')
                        ->label('Inicio'),

                    Forms\Components\DateTimePicker::make('ends_at')
                        ->label('Fin'),
                ])->columns(2),

            Forms\Components\Section::make('Imagen')
                ->schema([
                    SpatieMediaLibraryFileUpload::make('image')
                        ->label('Imagen del banner')
                        ->collection('image')
                        ->image()
                        ->imageEditor()
                        ->helperText('Se guarda en la colección media: image (single file recomendado).'),
                ])->collapsed(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('image')
                    ->collection('image')
                    ->label('Imagen')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Orden')
                    ->sortable(),

                Tables\Columns\TextColumn::make('starts_at')
                    ->label('Inicio')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('ends_at')
                    ->label('Fin')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}