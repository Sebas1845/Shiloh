@php
    $mapId = 'siloh-delivery-range-map-' . uniqid();
@endphp

<div
    x-data="silohDeliveryRangePreview('{{ $mapId }}')"
    x-init="init()"
    class="space-y-3"
>
    {{-- Mensaje cuando el local no maneja domicilios --}}
    <div
        x-show="!deliveryEnabled"
        class="rounded-xl border border-gray-200 bg-white p-4 text-sm text-gray-600 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400"
    >
        Activa la opción de domicilios para visualizar el rango del local en el mapa.
    </div>

    {{-- Mapa de rango --}}
    <div
        x-show="deliveryEnabled"
        x-cloak
        class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-900"
    >
        <div class="mb-3">
            <h3 class="text-sm font-semibold">
                Rango visual de domicilios
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-400">
                Este mapa muestra el rango gratis y el rango máximo configurado para el local.
            </p>
        </div>

        <template x-if="message">
            <div
                class="mb-3 rounded-lg p-3 text-sm"
                x-bind:class="messageType === 'success'
                    ? 'bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-300'
                    : 'bg-warning-50 text-warning-700 dark:bg-warning-500/10 dark:text-warning-300'"
            >
                <span x-text="message"></span>
            </div>
        </template>

        <div
            id="{{ $mapId }}"
            wire:ignore
            class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700"
            style="width: 100%; height: 340px; min-height: 340px;"
        ></div>

        <div class="mt-3 grid gap-3 md:grid-cols-2">
            <div class="rounded-lg bg-success-50 p-3 text-sm text-success-700 dark:bg-success-500/10 dark:text-success-300">
                <strong>Rango gratis:</strong>
                <span x-text="freeRadius"></span> km
            </div>

            <div class="rounded-lg bg-warning-50 p-3 text-sm text-warning-700 dark:bg-warning-500/10 dark:text-warning-300">
                <strong>Rango máximo:</strong>
                <span x-text="maxRadius"></span> km
            </div>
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

    window.silohDeliveryRangePreview = function (mapId) {
        return {
            map: null,
            marker: null,
            mapLoaded: false,
            mapLoading: false,
            lastSignature: null,

            deliveryEnabled: false,
            latitude: null,
            longitude: null,
            freeRadius: 0,
            maxRadius: 0,
            message: '',
            messageType: 'warning',

            init() {
                this.refresh(true);

                window.addEventListener('siloh-location-confirmed', (event) => {
                    this.latitude = Number(event.detail.latitude);
                    this.longitude = Number(event.detail.longitude);

                    setTimeout(() => {
                        this.refresh(true);
                    }, 250);
                });

                window.addEventListener('resize', () => {
                    if (this.map) {
                        this.map.resize();
                    }
                });

                setInterval(() => {
                    this.refresh(false);
                }, 700);
            },

            refresh(force = false) {
                this.deliveryEnabled = this.getBooleanField('delivery_enabled', false);
                this.latitude = this.getNumberField('latitude', null);
                this.longitude = this.getNumberField('longitude', null);
                this.freeRadius = this.getNumberField('delivery_free_radius_km', 0);
                this.maxRadius = this.getNumberField('delivery_max_radius_km', 0);

                if (!this.deliveryEnabled) {
                    this.message = '';
                    this.messageType = 'warning';
                    return;
                }

                if (this.latitude === null || this.longitude === null) {
                    this.message = 'Confirma primero la ubicación del local para visualizar los rangos.';
                    this.messageType = 'warning';
                    return;
                }

                if (this.maxRadius <= 0) {
                    this.message = 'Define un radio máximo mayor a 0 km para visualizar la cobertura.';
                    this.messageType = 'warning';
                } else if (this.freeRadius > this.maxRadius) {
                    this.message = 'El rango gratis no debería ser mayor que el rango máximo.';
                    this.messageType = 'warning';
                } else {
                    this.message = 'Rango de domicilio actualizado correctamente.';
                    this.messageType = 'success';
                }

                this.ensureMap();

                if (!this.map || !this.mapLoaded) {
                    return;
                }

                this.updateMap(force);
            },

            ensureMap() {
                if (this.map || this.mapLoading) {
                    if (this.map) {
                        setTimeout(() => {
                            this.map.resize();
                        }, 150);
                    }

                    return;
                }

                const container = document.getElementById(mapId);

                if (!container || container.offsetWidth === 0 || container.offsetHeight === 0) {
                    setTimeout(() => {
                        this.ensureMap();
                    }, 200);

                    return;
                }

                this.mapLoading = true;

                window.silohLoadMapbox(() => {
                    const token = @js(config('services.mapbox.public_token'));

                    if (!token) {
                        this.message = 'MAPBOX_PUBLIC_TOKEN no está configurado.';
                        this.messageType = 'warning';
                        this.mapLoading = false;
                        return;
                    }

                    mapboxgl.accessToken = token;

                    const initialLatitude = this.latitude ?? 4.7110;
                    const initialLongitude = this.longitude ?? -74.0721;

                    this.map = new mapboxgl.Map({
                        container: mapId,
                        style: 'mapbox://styles/mapbox/streets-v11',
                        center: [initialLongitude, initialLatitude],
                        zoom: 12,
                    });

                    this.map.addControl(new mapboxgl.NavigationControl(), 'top-right');

                    this.marker = new mapboxgl.Marker()
                        .setLngLat([initialLongitude, initialLatitude])
                        .addTo(this.map);

                    this.map.on('load', () => {
                        this.mapLoaded = true;
                        this.mapLoading = false;

                        setTimeout(() => {
                            this.map.resize();
                            this.updateMap(true);
                        }, 250);
                    });
                });
            },

            updateMap(force = false) {
                if (!this.latitude || !this.longitude) {
                    return;
                }

                const signature = [
                    this.latitude,
                    this.longitude,
                    this.freeRadius,
                    this.maxRadius,
                ].join('|');

                if (!force && signature === this.lastSignature) {
                    return;
                }

                this.lastSignature = signature;

                const center = [
                    Number(this.longitude),
                    Number(this.latitude),
                ];

                this.map.resize();
                this.map.setCenter(center);

                if (this.marker) {
                    this.marker.setLngLat(center);
                }

                this.drawCircleLayer(
                    'max-radius',
                    center,
                    this.maxRadius,
                    '#f59e0b',
                    0.16
                );

                this.drawCircleLayer(
                    'free-radius',
                    center,
                    this.freeRadius,
                    '#16a34a',
                    0.24
                );

                if (this.maxRadius > 0) {
                    const bounds = this.calculateBounds(center, this.maxRadius);

                    this.map.fitBounds(bounds, {
                        padding: 50,
                        maxZoom: 14,
                        duration: 500,
                    });
                }
            },

            drawCircleLayer(id, center, radiusKm, color, opacity) {
                if (!this.map || !this.mapLoaded) {
                    return;
                }

                const sourceId = `${id}-source`;
                const fillLayerId = `${id}-fill`;
                const lineLayerId = `${id}-line`;

                const data = radiusKm > 0
                    ? this.createCircleGeoJson(center, radiusKm)
                    : {
                        type: 'FeatureCollection',
                        features: [],
                    };

                if (!this.map.getSource(sourceId)) {
                    this.map.addSource(sourceId, {
                        type: 'geojson',
                        data,
                    });

                    this.map.addLayer({
                        id: fillLayerId,
                        type: 'fill',
                        source: sourceId,
                        paint: {
                            'fill-color': color,
                            'fill-opacity': opacity,
                        },
                    });

                    this.map.addLayer({
                        id: lineLayerId,
                        type: 'line',
                        source: sourceId,
                        paint: {
                            'line-color': color,
                            'line-width': 2,
                        },
                    });

                    return;
                }

                this.map.getSource(sourceId).setData(data);
            },

            createCircleGeoJson(center, radiusKm) {
                const points = 96;
                const coordinates = [];

                const longitude = Number(center[0]);
                const latitude = Number(center[1]);

                const distanceX = radiusKm / (111.320 * Math.cos(latitude * Math.PI / 180));
                const distanceY = radiusKm / 110.574;

                for (let i = 0; i < points; i++) {
                    const theta = (i / points) * (2 * Math.PI);
                    const x = distanceX * Math.cos(theta);
                    const y = distanceY * Math.sin(theta);

                    coordinates.push([
                        longitude + x,
                        latitude + y,
                    ]);
                }

                coordinates.push(coordinates[0]);

                return {
                    type: 'Feature',
                    geometry: {
                        type: 'Polygon',
                        coordinates: [coordinates],
                    },
                    properties: {},
                };
            },

            calculateBounds(center, radiusKm) {
                const longitude = Number(center[0]);
                const latitude = Number(center[1]);

                const distanceX = radiusKm / (111.320 * Math.cos(latitude * Math.PI / 180));
                const distanceY = radiusKm / 110.574;

                return [
                    [longitude - distanceX, latitude - distanceY],
                    [longitude + distanceX, latitude + distanceY],
                ];
            },

            getState(name) {
                try {
                    if (this.$wire) {
                        return this.$wire.get(`data.${name}`);
                    }
                } catch (error) {
                    // Fallback al DOM.
                }

                const element = this.getFieldElement(name);

                return element ? element.value : null;
            },

            getBooleanField(name, fallback = false) {
                const value = this.getState(name);

                if (value === null || value === undefined || value === '') {
                    return fallback;
                }

                return value === true
                    || value === 1
                    || value === '1'
                    || value === 'true'
                    || value === 'on';
            },

            getNumberField(name, fallback = 0) {
                const value = this.getState(name);

                if (value === null || value === undefined || value === '') {
                    return fallback;
                }

                const number = Number(value);

                return Number.isNaN(number) ? fallback : number;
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
    };
</script>