<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            [
                'name' => 'Super Admin',
                'description' => 'Control total del sistema y de todas las sedes.',
            ],
            [
                'name' => 'Administrador de Punto',
                'description' => 'Administra la operación completa de una sede o punto.',
            ],
            [
                'name' => 'Caja',
                'description' => 'Gestiona cobros, pedidos y operación básica de caja.',
            ],
            [
                'name' => 'Cocinero',
                'description' => 'Gestiona preparación y cambios de estado de cocina.',
            ],
            [
                'name' => 'Mesero',
                'description' => 'Gestiona mesas y pedidos presenciales.',
            ],
        ];

        foreach ($positions as $position) {
            Position::updateOrCreate(
                ['slug' => Str::slug($position['name'])],
                [
                    'name' => $position['name'],
                    'description' => $position['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
