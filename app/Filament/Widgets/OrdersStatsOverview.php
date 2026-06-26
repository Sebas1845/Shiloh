<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class OrdersStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek(); // Lunes

        $todayCount = Order::query()->whereDate('created_at', $today)->count();
        $weekCount  = Order::query()->where('created_at', '>=', $weekStart)->count();

        $pending = Order::query()->whereIn('status', ['pending', 'placed', 'confirmed', 'preparing'])->count();

        $revenueToday = (float) Order::query()
            ->whereDate('created_at', $today)
            ->whereNotIn('status', ['cancelled'])
            ->sum('total');

        return [
            Stat::make('Pedidos hoy', $todayCount),
            Stat::make('Pedidos semana', $weekCount),
            Stat::make('Pendientes', $pending),
            Stat::make('Ingresos hoy', '$' . number_format($revenueToday, 0, ',', '.')),
        ];
    }
}