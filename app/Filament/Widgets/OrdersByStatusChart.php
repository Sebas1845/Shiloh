<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrdersByStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Pedidos por estado (últimos 7 días)';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $rows = Order::query()
            ->selectRaw('status, COUNT(*) as c')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('status')
            ->orderByDesc('c')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Pedidos',
                    'data' => $rows->pluck('c')->toArray(),
                ],
            ],
            'labels' => $rows->pluck('status')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}