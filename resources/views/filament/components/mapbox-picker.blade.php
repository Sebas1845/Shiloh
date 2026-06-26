@php
    $mapId = 'siloh-location-map-' . uniqid();
@endphp

<div
    x-data="silohMapboxLocationPicker('{{ $mapId }}')"
    x-init="init()"
    class="space-y-4"
>
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-900">

        {{-- Vista cerrada / guiada --}}
        <div x-show="!mapVisible" class="space-y-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h3 class="text-sm font-semibold">
                        Ubicación del local
                    </h3>

                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Escribe la dirección del local, busca la ubicación en el mapa y confírmala.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <x-filament::button
                        type="button"
                        icon="heroicon-o-magnifying-glass"
                        x-on:click="searchFromAddress()"
                    >
                        Buscar en mapa
                    </x-filament::button>

                    <x-filament::button
                        type="button"
                        color="gray"
                        icon="heroicon-o-map"
                        x-show="confirmed"
                        x-on:click="editLocation()"
                    >
                        Cambiar ubicación
                    </x-filament::button>
                </div>
            </div>

            <template x-if="confirmed">
                <div class="rounded-lg bg-success-50 p-3 text-sm text-success-700 dark:bg-success-500/10 dark:text-success-300">
                    <div class="font-semibold">
                        Ubicación confirmada
                    </div>

                    <div class="mt-1">
                        La latitud y longitud fueron guardadas en segundo plano.
                    </div>

                    <template x-if="selectedAddressData && selectedAddressData.address">
                        <div class="mt-2 text-xs opacity-90">
                            <strong>Dirección:</strong>
                            <span x-text="selectedAddressData.address"></span>
                        </div>
                    </template>
                </div>
            </template>

            <template x-if="!confirmed">
                <div class="rounded-lg bg-warning-50 p-3 text-sm text-warning-700 dark:bg-warning-500/10 dark:text-warning-300">
                    Para continuar, busca la dirección en el mapa y confirma la ubicación del local.
                </div>
            </template>

            <template x-if="message && !confirmed">
                <div class="rounded-lg bg-warning-50 p-3 text-sm text-warning-700 dark:bg-warning-500/10 dark:text-warning-300">
                    <span x-text="message"></span>
                </div>
            </template>
        </div>

        {{-- Vista abierta del mapa --}}
        <div x-show="mapVisible" x-cloak class="space-y-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h3 class="text-sm font-semibold">
                        Confirmar ubicación en el mapa
                    </h3>

                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Revisa el punto, muévelo si hace falta y confirma la ubicación del local.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <x-filament::button
                        type="button"
                        icon="heroicon-o-magnifying-glass"
                        x-on:click="searchFromAddress()"
                    >
                        Buscar otra vez
                    </x-filament::button>

                    <x-filament::button
                        type="button"
                        color="success"
                        icon="heroicon-o-check-circle"
                        x-on:click="confirmLocation()"
                    >
                        Confirmar ubicación
                    </x-filament::button>

                    <x-filament::button
                        type="button"
                        color="gray"
                        icon="heroicon-o-x-mark"
                        x-on:click="closeMap()"
                    >
                        Cerrar mapa
                    </x-filament::button>
                </div>
            </div>

            <template x-if="message">
                <div
                    class="rounded-lg p-3 text-sm"
                    x-bind:class="confirmed
                        ? 'bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-300'
                        : 'bg-warning-50 text-warning-700 dark:bg-warning-500/10 dark:text-warning-300'"
                >
                    <span x-text="message"></span>
                </div>
            </template>

            <template x-if="results.length > 0">
                <div class="space-y-2">
                    <p class="text-xs font-semibold uppercase text-gray-500">
                        Resultados encontrados
                    </p>

                    <template x-for="result in results" :key="result.id || result.label">
                        <button
                            type="button"
                            x-on:click="selectResult(result)"
                            class="block w-full rounded-lg border border-gray-200 px-3 py-2 text-left text-sm hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800"
                        >
                            <span x-text="result.label"></span>
                        </button>
                    </template>
                </div>
            </template>

            <div
                id="{{ $mapId }}"
                wire:ignore
                class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700"
                style="width: 100%; height: 380px; min-height: 380px;"
            ></div>

            <p class="text-xs text-gray-500">
                Puedes mover el marcador o hacer clic en el mapa para ajustar la ubicación antes de confirmar.
            </p>
        </div>
    </div>
</div>

<script>
    window.silohLoadMapbox = window.silohLoadMapbox || function (callback) {
        if (window.mapboxgl) {
            callback();
            return;
        }

        window.silohMapboxCallbacks = window.silohMapboxCallbacks || [];
        window.silohMapboxCallbacks.push(callback);

        if (window.silohMapboxLoading) {
            return;
        }

        window.silohMapboxLoading = true;

        if (!document.getElementById('siloh-mapbox-css')) {
            const link = document.createElement('link');
            link.id = 'siloh-mapbox-css';
            link.rel = 'stylesheet';
            link.href = 'https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css';
            document.head.appendChild(link);
        }

        const script = document.createElement('script');
        script.id = 'siloh-mapbox-js';
        script.src = 'https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js';

        script.onload = function () {
            window.silohMapboxLoading = false;

            const callbacks = window.silohMapboxCallbacks || [];
            window.silohMapboxCallbacks = [];

            callbacks.forEach((item) => item());
        };

        script.onerror = function () {
            window.silohMapboxLoading = false;
            window.silohMapboxCallbacks = [];
        };

        document.head.appendChild(script);
    };

    function silohMapboxLocationPicker(mapId) {
        return {
            map: null,
            marker: null,
            mapLoaded: false,
            mapLoading: false,
            pendingCallbacks: [],

            results: [],
            message: '',
            confirmed: false,
            mapVisible: false,

            selectedLocation: null,
            selectedAddressData: null,

            init() {
                const latitude = this.getNumberField('latitude', null);
                const longitude = this.getNumberField('longitude', null);
                const address = this.getFieldValue('address');
                const city = this.getFieldValue('city');
                const state = this.getFieldValue('state');

                if (latitude !== null && longitude !== null) {
                    this.selectedLocation = {
                        latitude: latitude,
                        longitude: longitude,
                    };

                    this.selectedAddressData = {
                        address: address || '',
                        city: city || '',
                        state: state || '',
                    };

                    this.confirmed = true;
                    this.mapVisible = false;
                    this.message = 'La ubicación del local ya está confirmada.';
                } else {
                    this.confirmed = false;
                    this.mapVisible = false;
                    this.message = '';
                }
            },

            searchFromAddress() {
                const address = this.getFieldValue('address');
                const city = this.getFieldValue('city');
                const state = this.getFieldValue('state');

                const query = [address, city, state, 'Colombia']
                    .filter(Boolean)
                    .join(', ');

                if (!query || query.length < 5) {
                    this.message = 'Escribe una dirección antes de buscar en el mapa.';
                    this.mapVisible = false;
                    return;
                }

                this.mapVisible = true;
                this.confirmed = false;
                this.message = 'Buscando dirección...';
                this.results = [];

                this.$nextTick(() => {
                    this.ensureMap(() => {
                        fetch(`/mapbox/search-address?query=${encodeURIComponent(query)}`)
                            .then(response => response.json())
                            .then(results => {
                                this.results = Array.isArray(results) ? results : [];

                                if (!this.results.length) {
                                    this.message = 'No encontramos resultados. Ajusta la dirección e intenta de nuevo.';
                                    return;
                                }

                                this.selectResult(this.results[0]);
                                this.message = 'Seleccionamos el resultado más cercano. Revisa el mapa y confirma la ubicación.';
                            })
                            .catch(() => {
                                this.message = 'No fue posible buscar la dirección en Mapbox.';
                            });
                    });
                });
            },

            editLocation() {
                this.mapVisible = true;
                this.confirmed = false;
                this.message = 'Puedes ajustar la ubicación y confirmarla de nuevo.';

                this.$nextTick(() => {
                    this.ensureMap(() => {
                        const latitude = this.getNumberField('latitude', null);
                        const longitude = this.getNumberField('longitude', null);

                        if (latitude !== null && longitude !== null) {
                            this.selectedLocation = {
                                latitude: latitude,
                                longitude: longitude,
                            };

                            this.marker.setLngLat([longitude, latitude]);

                            this.map.flyTo({
                                center: [longitude, latitude],
                                zoom: 16,
                            });
                        }

                        setTimeout(() => {
                            this.map.resize();
                        }, 150);
                    });
                });
            },

            closeMap() {
                this.mapVisible = false;
                this.results = [];

                const latitude = this.getNumberField('latitude', null);
                const longitude = this.getNumberField('longitude', null);

                if (latitude !== null && longitude !== null) {
                    this.confirmed = true;
                    this.message = 'Se conservó la ubicación confirmada anteriormente.';
                    return;
                }

                this.confirmed = false;
                this.message = 'El mapa fue cerrado. Puedes volver a buscar la dirección cuando lo necesites.';
            },

            selectResult(result) {
                if (!result.latitude || !result.longitude) {
                    this.message = 'Este resultado no tiene coordenadas válidas.';
                    return;
                }

                const latitude = parseFloat(result.latitude);
                const longitude = parseFloat(result.longitude);

                this.selectedLocation = {
                    latitude: latitude,
                    longitude: longitude,
                };

                this.selectedAddressData = {
                    address: result.address || result.label || '',
                    city: result.city || '',
                    state: result.state || '',
                };

                this.confirmed = false;
                this.mapVisible = true;

                this.ensureMap(() => {
                    this.marker.setLngLat([longitude, latitude]);

                    this.map.flyTo({
                        center: [longitude, latitude],
                        zoom: 16,
                    });

                    setTimeout(() => {
                        this.map.resize();
                    }, 150);
                });
            },

            confirmLocation() {
                if (!this.selectedLocation) {
                    this.message = 'Primero selecciona una ubicación en el mapa.';
                    this.mapVisible = true;
                    return;
                }

                this.setFieldValue('latitude', this.selectedLocation.latitude);
                this.setFieldValue('longitude', this.selectedLocation.longitude);

                if (this.selectedAddressData) {
                    if (this.selectedAddressData.address) {
                        this.setFieldValue('address', this.selectedAddressData.address);
                    }

                    if (this.selectedAddressData.city) {
                        this.setFieldValue('city', this.selectedAddressData.city);
                    }

                    if (this.selectedAddressData.state) {
                        this.setFieldValue('state', this.selectedAddressData.state);
                    }
                }

                this.confirmed = true;
                this.mapVisible = false;
                this.results = [];
                this.message = 'Ubicación confirmada. Latitud y longitud fueron guardadas en segundo plano.';

                window.dispatchEvent(new CustomEvent('siloh-location-confirmed', {
                    detail: {
                        latitude: Number(this.selectedLocation.latitude),
                        longitude: Number(this.selectedLocation.longitude),
                    },
                }));
            },

            ensureMap(callback = null) {
                if (callback) {
                    this.pendingCallbacks.push(callback);
                }

                if (this.map && this.mapLoaded) {
                    setTimeout(() => {
                        this.map.resize();
                        this.runPendingCallbacks();
                    }, 100);

                    return;
                }

                if (this.mapLoading) {
                    return;
                }

                const container = document.getElementById(mapId);

                if (!container || container.offsetWidth === 0 || container.offsetHeight === 0) {
                    setTimeout(() => {
                        this.ensureMap();
                    }, 150);

                    return;
                }

                this.mapLoading = true;

                window.silohLoadMapbox(() => {
                    const token = @js(config('services.mapbox.public_token'));

                    if (!token) {
                        this.message = 'MAPBOX_PUBLIC_TOKEN no está configurado.';
                        this.mapLoading = false;
                        return;
                    }

                    mapboxgl.accessToken = token;

                    const initialLatitude = this.getNumberField('latitude', 4.7110);
                    const initialLongitude = this.getNumberField('longitude', -74.0721);

                    this.selectedLocation = this.selectedLocation || {
                        latitude: initialLatitude,
                        longitude: initialLongitude,
                    };

                    this.map = new mapboxgl.Map({
                        container: mapId,
                        style: 'mapbox://styles/mapbox/streets-v11',
                        center: [initialLongitude, initialLatitude],
                        zoom: 14,
                    });

                    this.map.addControl(new mapboxgl.NavigationControl(), 'top-right');

                    this.marker = new mapboxgl.Marker({
                        draggable: true,
                    })
                        .setLngLat([initialLongitude, initialLatitude])
                        .addTo(this.map);

                    this.marker.on('dragend', () => {
                        const lngLat = this.marker.getLngLat();

                        this.selectedLocation = {
                            latitude: lngLat.lat,
                            longitude: lngLat.lng,
                        };

                        this.confirmed = false;
                        this.message = 'Ubicación ajustada. Confirma para guardar este punto.';

                        this.reverseGeocode(lngLat.lat, lngLat.lng);
                    });

                    this.map.on('click', (event) => {
                        const latitude = event.lngLat.lat;
                        const longitude = event.lngLat.lng;

                        this.marker.setLngLat([longitude, latitude]);

                        this.selectedLocation = {
                            latitude: latitude,
                            longitude: longitude,
                        };

                        this.confirmed = false;
                        this.message = 'Ubicación seleccionada en el mapa. Confirma para guardar este punto.';

                        this.reverseGeocode(latitude, longitude);
                    });

                    this.map.on('load', () => {
                        this.mapLoaded = true;
                        this.mapLoading = false;

                        setTimeout(() => {
                            this.map.resize();
                            this.runPendingCallbacks();
                        }, 200);
                    });
                });
            },

            runPendingCallbacks() {
                const callbacks = this.pendingCallbacks || [];
                this.pendingCallbacks = [];

                callbacks.forEach((callback) => callback());
            },

            reverseGeocode(latitude, longitude) {
                fetch(`/mapbox/reverse-geocode?latitude=${latitude}&longitude=${longitude}`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data) {
                            return;
                        }

                        this.selectedAddressData = {
                            address: data.address || '',
                            city: data.city || '',
                            state: data.state || '',
                        };
                    })
                    .catch(() => {
                        this.selectedAddressData = null;
                    });
            },

            getState(name) {
                try {
                    if (this.$wire) {
                        return this.$wire.get(`data.${name}`);
                    }
                } catch (error) {
                    // Fallback al input físico.
                }

                const element = this.getFieldElement(name);

                return element ? element.value : null;
            },

            getFieldValue(name) {
                const value = this.getState(name);

                if (value === null || value === undefined) {
                    return '';
                }

                return value;
            },

            getNumberField(name, fallback = 0) {
                const value = this.getState(name);

                if (value === null || value === undefined || value === '') {
                    return fallback;
                }

                const number = Number(value);

                return Number.isNaN(number) ? fallback : number;
            },

            setFieldValue(name, value) {
                const normalizedValue = value ?? '';

                try {
                    if (this.$wire) {
                        this.$wire.set(`data.${name}`, normalizedValue);
                    }
                } catch (error) {
                    // Fallback al input físico.
                }

                const element = this.getFieldElement(name);

                if (element) {
                    element.value = normalizedValue;
                    element.dispatchEvent(new Event('input', { bubbles: true }));
                    element.dispatchEvent(new Event('change', { bubbles: true }));
                }
            },

            getFieldElement(name) {
                const elements = Array.from(document.querySelectorAll('input, textarea, select'));

                return elements.find((element) => {
                    if (element.name === name) {
                        return true;
                    }

                    if (element.name === `data[${name}]`) {
                        return true;
                    }

                    return Array.from(element.attributes).some((attribute) => {
                        return attribute.name.startsWith('wire:model')
                            && attribute.value === `data.${name}`;
                    });
                });
            },
        };
    }
</script>