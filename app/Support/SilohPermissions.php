<?php

namespace App\Support;

class SilohPermissions
{
    public static function grouped(): array
    {
        return [
            'Locales y domicilios' => [
                'stores.view' => 'Ver locales',
                'stores.manage' => 'Gestionar locales',
                'delivery.manage' => 'Gestionar domicilios',
            ],

            'Menú' => [
                'menu.view' => 'Ver menú',
                'menu.manage' => 'Gestionar menú',
                'menu.prices' => 'Cambiar precios',
                'menu.availability' => 'Cambiar disponibilidad',
            ],

            'Pedidos' => [
                'orders.view' => 'Ver pedidos',
                'orders.create' => 'Realizar pedidos',
                'orders.manage' => 'Gestionar pedidos',
                'orders.cancel' => 'Cancelar pedidos',
                'orders.change_status' => 'Cambiar estado del pedido',
            ],

            'Cocina' => [
                'kitchen.view' => 'Ver cocina',
                'kitchen.manage' => 'Gestionar preparación',
            ],

            'Pagos y caja' => [
                'payments.view' => 'Ver pagos',
                'payments.receive' => 'Recibir pagos',
                'bills.close' => 'Cerrar cuenta',
                'cash.view' => 'Ver caja',
                'cash.close' => 'Cerrar caja',
                'cash.manage' => 'Gestionar caja',
                'cash.reopen' => 'Reabrir caja',
            ],

            'Devoluciones' => [
                'refunds.request' => 'Solicitar devolución',
                'refunds.approve' => 'Aprobar devolución',
                'refunds.reject' => 'Rechazar devolución',
                'refunds.execute' => 'Ejecutar devolución',
                'refunds.manage' => 'Gestionar devoluciones',
            ],

            'Empleados y permisos' => [
                'employees.view' => 'Ver empleados',
                'employees.manage' => 'Gestionar empleados',
                'employees.permissions' => 'Gestionar permisos personales',
                'roles.view' => 'Ver roles',
                'roles.manage' => 'Gestionar roles',
            ],

            'Reportes' => [
                'reports.view' => 'Ver reportes',
                'reports.sales' => 'Ver ventas',
                'reports.cash' => 'Ver reportes de caja',
                'reports.products' => 'Ver reportes de productos',
            ],

            'Configuración' => [
                'settings.view' => 'Ver configuración',
                'settings.manage' => 'Gestionar configuración',
            ],
        ];
    }

    public static function all(): array
    {
        return collect(self::grouped())
            ->flatMap(fn (array $permissions) => array_keys($permissions))
            ->values()
            ->all();
    }

    public static function labels(): array
    {
        return collect(self::grouped())
            ->flatMap(fn (array $permissions) => $permissions)
            ->toArray();
    }

    public static function roleDefaults(): array
    {
        return [
            'Administrador' => self::all(),

            'Administrador del punto' => [
                'stores.view',
                'stores.manage',
                'delivery.manage',

                'menu.view',
                'menu.manage',
                'menu.prices',
                'menu.availability',

                'orders.view',
                'orders.create',
                'orders.manage',
                'orders.cancel',
                'orders.change_status',

                'kitchen.view',
                'kitchen.manage',

                'payments.view',
                'payments.receive',
                'bills.close',
                'cash.view',
                'cash.close',
                'cash.manage',

                'refunds.request',
                'refunds.approve',
                'refunds.reject',
                'refunds.manage',

                'employees.view',
                'employees.manage',
                'employees.permissions',
                'roles.view',

                'reports.view',
                'reports.sales',
                'reports.cash',
                'reports.products',

                'settings.view',
            ],

            'Supervisor' => [
                'stores.view',

                'menu.view',
                'menu.availability',

                'orders.view',
                'orders.create',
                'orders.manage',
                'orders.cancel',
                'orders.change_status',

                'kitchen.view',
                'kitchen.manage',

                'payments.view',
                'payments.receive',
                'bills.close',
                'cash.view',
                'cash.close',

                'refunds.request',
                'refunds.approve',
                'refunds.reject',

                'employees.view',

                'reports.view',
                'reports.sales',
                'reports.cash',
            ],

            'Cajero' => [
                'menu.view',

                'orders.view',
                'orders.create',
                'orders.manage',

                'payments.view',
                'payments.receive',
                'bills.close',

                'cash.view',
                'cash.close',

                'refunds.request',
            ],

            'Cocinero' => [
                'orders.view',
                'orders.change_status',

                'kitchen.view',
                'kitchen.manage',

                'menu.view',
            ],

            'Domiciliario' => [
                'orders.view',
                'orders.change_status',

                'delivery.manage',
            ],
        ];
    }
}