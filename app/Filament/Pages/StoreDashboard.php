<?php

namespace App\Filament\Pages;

use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\StoreLocationResource;
use App\Filament\Resources\UserResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreLocation;
use App\Models\User;
use Filament\Pages\Dashboard;

class StoreDashboard extends Dashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Inicio';

    protected static ?string $title = 'Inicio';

    protected static ?int $navigationSort = 1;

    protected static string $routePath = '/';

    protected static string $view = 'filament.pages.store-dashboard';

    public int $storesCount = 0;

    public int $categoriesCount = 0;

    public int $productsCount = 0;

    public int $employeesCount = 0;

    public string $createStoreUrl = '';

    public string $createCategoryUrl = '';

    public string $createProductUrl = '';

    public string $createEmployeeUrl = '';

    public string $nextStep = 'store';

    public function mount(): void
    {
        $this->storesCount = StoreLocation::count();
        $this->categoriesCount = Category::count();
        $this->productsCount = Product::count();

        $authId = auth()->id();

        $this->employeesCount = User::query()
            ->when($authId, fn ($query) => $query->where('id', '!=', $authId))
            ->count();

        $this->createStoreUrl = StoreLocationResource::getUrl('create');
        $this->createCategoryUrl = CategoryResource::getUrl('create');
        $this->createProductUrl = ProductResource::getUrl('create');
        $this->createEmployeeUrl = UserResource::getUrl('create');

        if ($this->storesCount === 0) {
            $this->nextStep = 'store';
            return;
        }

        if ($this->categoriesCount === 0 || $this->productsCount === 0) {
            $this->nextStep = 'menu';
            return;
        }

        if ($this->employeesCount === 0) {
            $this->nextStep = 'employees';
            return;
        }

        $this->nextStep = 'ready';
    }
}