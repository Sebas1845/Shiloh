<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\Branch;
use App\Models\Position;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $modelLabel = 'Empleado';

    protected static ?string $pluralModelLabel = 'Empleados';

    protected static ?string $navigationGroup = 'Primeros pasos';

    protected static ?string $navigationLabel = 'Empleados';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Antes de crear empleados')
                ->description('Primero debe existir al menos un local para poder asignar empleados.')
                ->visible(fn() => Branch::count() === 0)
                ->schema([
                    Forms\Components\Placeholder::make('no_branch_warning')
                        ->label('')
                        ->content('No hay locales creados. Crea primero un local antes de registrar empleados.'),
                ]),

            Forms\Components\Section::make('Datos básicos del empleado')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nombre completo')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('email')
                        ->label('Correo electrónico')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    Forms\Components\TextInput::make('phone')
                        ->label('Teléfono')
                        ->tel()
                        ->maxLength(30),

                    Forms\Components\Select::make('status')
                        ->label('Estado')
                        ->options([
                            'active' => 'Activo',
                            'inactive' => 'Inactivo',
                            'suspended' => 'Suspendido',
                        ])
                        ->default('active')
                        ->required(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Acceso al sistema')
                ->description('Define si el empleado podrá ingresar al panel y qué rol tendrá.')
                ->schema([
                    Forms\Components\TextInput::make('password')
                        ->label('Contraseña')
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn($state) => filled($state) ? bcrypt($state) : null)
                        ->dehydrated(fn($state) => filled($state))
                        ->required(fn(string $operation): bool => $operation === 'create')
                        ->helperText('En edición puedes dejarla vacía para conservar la contraseña actual.'),

                    Forms\Components\Select::make('roles')
                        ->label('Rol del empleado')
                        ->multiple()
                        ->relationship('roles', 'name')
                        ->options(fn() => Role::pluck('name', 'name'))
                        ->preload()
                        ->searchable()
                        ->helperText('Ejemplo: administrador, supervisor, cajero, cocinero o domiciliario.'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Asignación al local')
                ->description('Asigna el empleado a uno o varios locales.')
                ->schema([
                    Forms\Components\Select::make('position_id')
                        ->label('Cargo')
                        ->options(fn() => Position::pluck('name', 'id'))
                        ->searchable()
                        ->preload(),

                    Forms\Components\Select::make('branches')
                        ->label('Locales asignados')
                        ->multiple()
                        ->relationship('branches', 'name')
                        ->options(fn() => Branch::pluck('name', 'id'))
                        ->preload()
                        ->searchable()
                        ->required()
                        ->helperText('El empleado solo debería operar los locales asignados.'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateHeading('Aún no hay empleados')
            ->emptyStateDescription('Después de crear tu local, registra empleados y asígnales un rol.')
            ->emptyStateIcon('heroicon-o-users')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Empleado')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Correo')
                    ->searchable(),

                Tables\Columns\TextColumn::make('position.name')
                    ->label('Cargo')
                    ->placeholder('Sin cargo'),

                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Rol')
                    ->badge()
                    ->separator(', '),

                Tables\Columns\TextColumn::make('branches.name')
                    ->label('Locales')
                    ->badge()
                    ->separator(', ')
                    ->limit(30),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Estado')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'active' => 'Activo',
                        'inactive' => 'Inactivo',
                        'suspended' => 'Suspendido',
                        default => $state,
                    })
                    ->colors([
                        'success' => 'active',
                        'warning' => 'inactive',
                        'danger' => 'suspended',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->before(function () {
                        if (Branch::count() === 0) {
                            Notification::make()
                                ->title('Primero crea un local')
                                ->body('Antes de registrar empleados debes crear al menos un local.')
                                ->warning()
                                ->send();

                            return false;
                        }

                        return true;
                    }),
            ]);
    }

    public static function shouldRegisterNavigation(): bool
    {
        return \App\Models\StoreLocation::query()->exists();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
