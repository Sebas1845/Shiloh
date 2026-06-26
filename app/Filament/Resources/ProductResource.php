<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreLocation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Menú';

    protected static ?string $navigationLabel = 'Productos';

    protected static ?string $modelLabel = 'Producto';

    protected static ?string $pluralModelLabel = 'Productos';

    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return StoreLocation::query()->exists()
            && Category::query()->exists();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Imagen del producto')
                    ->description('Agrega una imagen clara y atractiva para mostrar el producto en el menú.')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('product_image')
                            ->label('Imagen principal')
                            ->collection('product_image')
                            ->image()
                            ->imageEditor()
                            ->imagePreviewHeight('220')
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->maxSize(2048)
                            ->helperText('Formatos permitidos: JPG, PNG o WEBP. Tamaño máximo: 2 MB.'),

                        SpatieMediaLibraryFileUpload::make('product_gallery')
                            ->label('Galería de imágenes')
                            ->collection('product_gallery')
                            ->multiple()
                            ->reorderable()
                            ->image()
                            ->imageEditor()
                            ->imagePreviewHeight('160')
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->maxFiles(5)
                            ->maxSize(2048)
                            ->helperText('Opcional. Puedes agregar hasta 5 imágenes adicionales.'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Datos principales del producto')
                    ->description('Crea el producto que aparecerá en el menú del local.')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nombre del producto')
                                    ->placeholder('Ej: Hamburguesa clásica')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\Select::make('category_id')
                                    ->label('Categoría')
                                    ->relationship(
                                        name: 'category',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn ($query) => $query
                                            ->where('is_active', true)
                                            ->orderBy('sort_order')
                                            ->orderBy('name')
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Ejemplo: hamburguesas, bebidas, combos, adicionales.'),
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('Descripción')
                            ->placeholder('Describe brevemente el producto.')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('base_price')
                                    ->label('Precio base')
                                    ->numeric()
                                    ->prefix('$')
                                    ->default(0)
                                    ->minValue(0)
                                    ->required()
                                    ->helperText('Este será el precio general del producto.'),

                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Orden en el menú')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->helperText('Menor número aparece primero.'),
                            ]),
                    ]),

                Forms\Components\Section::make('Disponibilidad en locales')
                    ->description('Selecciona en qué locales estará disponible este producto.')
                    ->schema([
                        Forms\Components\Select::make('storeLocations')
                            ->label('Locales donde se venderá')
                            ->multiple()
                            ->relationship(
                                name: 'storeLocations',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query
                                    ->where('is_active', true)
                                    ->orderBy('name')
                            )
                            ->default(fn () => StoreLocation::query()
                                ->where('is_active', true)
                                ->pluck('id')
                                ->toArray())
                            ->preload()
                            ->searchable()
                            ->required()
                            ->helperText('Puedes seleccionar uno o varios locales.'),
                    ]),

                Forms\Components\Section::make('Inventario básico')
                    ->description('Por ahora el inventario será simple. Luego se puede mejorar con recetas e insumos.')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Toggle::make('track_stock')
                                    ->label('Controlar stock')
                                    ->helperText('Actívalo si quieres limitar ventas por cantidad disponible.')
                                    ->default(false)
                                    ->live(),

                                Forms\Components\TextInput::make('stock')
                                    ->label('Stock disponible')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->visible(fn (Forms\Get $get): bool => (bool) $get('track_stock'))
                                    ->required(fn (Forms\Get $get): bool => (bool) $get('track_stock')),
                            ]),
                    ]),

                Forms\Components\Section::make('Estado del producto')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Toggle::make('is_active')
                                    ->label('Producto activo')
                                    ->helperText('Si está apagado, no aparecerá disponible para vender.')
                                    ->default(true),

                                Forms\Components\Toggle::make('is_featured')
                                    ->label('Producto destacado')
                                    ->helperText('Úsalo para productos recomendados o principales.')
                                    ->default(false),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateHeading('Aún no tienes productos')
            ->emptyStateDescription('Crea los productos del menú y asígnalos a uno o varios locales.')
            ->emptyStateIcon('heroicon-o-rectangle-stack')
            ->columns([
                SpatieMediaLibraryImageColumn::make('product_image')
                    ->label('Imagen')
                    ->collection('product_image')
                    ->size(64)
                    ->square(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Producto')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Categoría')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('base_price')
                    ->label('Precio')
                    ->money('COP')
                    ->sortable(),

                Tables\Columns\TextColumn::make('storeLocations.name')
                    ->label('Locales')
                    ->badge()
                    ->separator(', ')
                    ->limit(40),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Destacado')
                    ->boolean(),

                Tables\Columns\IconColumn::make('track_stock')
                    ->label('Stock')
                    ->boolean(),

                Tables\Columns\TextColumn::make('stock')
                    ->label('Cantidad')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Orden')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Categoría')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Producto activo'),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Producto destacado'),

                Tables\Filters\TernaryFilter::make('track_stock')
                    ->label('Controla stock'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Editar'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Eliminar seleccionados'),
                ]),
            ])
            ->defaultSort('sort_order');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}