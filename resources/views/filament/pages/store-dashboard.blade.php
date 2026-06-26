<x-filament-panels::page>
    <div class="space-y-6">

        @if ($nextStep === 'store')
            <x-filament::section>
                <div class="space-y-5">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight">
                            Bienvenido a SILOH
                        </h2>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Para empezar a vender, primero debes crear tu local. Después podrás configurar el menú,
                            domicilios, empleados, horarios y pedidos.
                        </p>
                    </div>

                    <div class="rounded-xl border border-warning-300 bg-warning-50 p-4 text-sm text-warning-800 dark:border-warning-500/30 dark:bg-warning-500/10 dark:text-warning-300">
                        Aún no tienes ningún local creado.
                    </div>

                    <x-filament::button
                        tag="a"
                        href="{{ $createStoreUrl }}"
                        icon="heroicon-o-map-pin"
                        size="lg"
                    >
                        Crear mi primer local
                    </x-filament::button>
                </div>
            </x-filament::section>
        @endif

        @if ($nextStep === 'menu')
            <x-filament::section>
                <div class="space-y-5">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight">
                            Siguiente paso: crea el menú
                        </h2>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Ya tienes el local creado. Ahora configura las categorías y productos que se venderán en el negocio.
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">

                        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold uppercase text-gray-500">
                                        Paso 2.1
                                    </p>

                                    <h3 class="mt-1 text-lg font-semibold">
                                        Categorías del menú
                                    </h3>
                                </div>

                                @if ($categoriesCount > 0)
                                    <span class="rounded-full bg-success-50 px-3 py-1 text-xs font-semibold text-success-700 dark:bg-success-500/10 dark:text-success-300">
                                        Listo
                                    </span>
                                @else
                                    <span class="rounded-full bg-warning-50 px-3 py-1 text-xs font-semibold text-warning-700 dark:bg-warning-500/10 dark:text-warning-300">
                                        Pendiente
                                    </span>
                                @endif
                            </div>

                            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                                Crea categorías como hamburguesas, perros, bebidas, combos o adicionales.
                            </p>

                            <x-filament::button
                                tag="a"
                                href="{{ $createCategoryUrl }}"
                                icon="heroicon-o-plus"
                                size="sm"
                                class="mt-4"
                            >
                                Crear categoría
                            </x-filament::button>
                        </div>

                        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold uppercase text-gray-500">
                                        Paso 2.2
                                    </p>

                                    <h3 class="mt-1 text-lg font-semibold">
                                        Productos
                                    </h3>
                                </div>

                                @if ($productsCount > 0)
                                    <span class="rounded-full bg-success-50 px-3 py-1 text-xs font-semibold text-success-700 dark:bg-success-500/10 dark:text-success-300">
                                        Listo
                                    </span>
                                @else
                                    <span class="rounded-full bg-warning-50 px-3 py-1 text-xs font-semibold text-warning-700 dark:bg-warning-500/10 dark:text-warning-300">
                                        Pendiente
                                    </span>
                                @endif
                            </div>

                            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                                Crea los productos y asígnalos al local donde estarán disponibles.
                            </p>

                            <x-filament::button
                                tag="a"
                                href="{{ $createProductUrl }}"
                                icon="heroicon-o-plus"
                                size="sm"
                                class="mt-4"
                                :disabled="$categoriesCount === 0"
                            >
                                Crear producto
                            </x-filament::button>

                            @if ($categoriesCount === 0)
                                <p class="mt-2 text-xs text-warning-600 dark:text-warning-400">
                                    Primero crea una categoría para poder registrar productos.
                                </p>
                            @endif
                        </div>

                    </div>
                </div>
            </x-filament::section>
        @endif

        @if ($nextStep === 'employees')
            <x-filament::section>
                <div class="space-y-5">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight">
                            Siguiente paso: crea empleados
                        </h2>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            El local y el menú ya están creados. Ahora registra los empleados y asígnales un rol.
                        </p>
                    </div>

                    <x-filament::button
                        tag="a"
                        href="{{ $createEmployeeUrl }}"
                        icon="heroicon-o-users"
                        size="lg"
                    >
                        Crear empleado
                    </x-filament::button>
                </div>
            </x-filament::section>
        @endif

        @if ($nextStep === 'ready')
            <x-filament::section>
                <div class="space-y-5">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight">
                            Configuración inicial lista
                        </h2>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Ya tienes la base del negocio configurada. Puedes seguir ajustando menú, empleados, horarios y pedidos.
                        </p>
                    </div>
                </div>
            </x-filament::section>
        @endif

        <x-filament::section>
            <div class="space-y-4">
                <h3 class="text-lg font-semibold">
                    Progreso de configuración
                </h3>

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-xs font-semibold uppercase text-gray-500">
                            Paso 1
                        </p>

                        <h4 class="mt-1 font-semibold">
                            Local
                        </h4>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            {{ $storesCount }} local(es) creado(s).
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-xs font-semibold uppercase text-gray-500">
                            Paso 2
                        </p>

                        <h4 class="mt-1 font-semibold">
                            Menú
                        </h4>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            {{ $categoriesCount }} categoría(s), {{ $productsCount }} producto(s).
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-xs font-semibold uppercase text-gray-500">
                            Paso 3
                        </p>

                        <h4 class="mt-1 font-semibold">
                            Empleados
                        </h4>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            {{ $employeesCount }} empleado(s) creado(s).
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-xs font-semibold uppercase text-gray-500">
                            Paso 4
                        </p>

                        <h4 class="mt-1 font-semibold">
                            Operación
                        </h4>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Pedidos, horarios y reportes se activan después del menú.
                        </p>
                    </div>

                </div>
            </div>
        </x-filament::section>

    </div>
</x-filament-panels::page>