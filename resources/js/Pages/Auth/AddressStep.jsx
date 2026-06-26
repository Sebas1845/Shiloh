import { useMemo, useState } from "react";
import axios from "axios";
import { AddressAutofill } from "@mapbox/search-js-react";

export default function AddressStep({ initialEmail = "" }) {
    const mapboxToken = import.meta.env.VITE_MAPBOX_PUBLIC_TOKEN;

    const [form, setForm] = useState({
        email: initialEmail,
        label: "Principal",
        recipient_name: "",
        phone: "",
        city: "Neiva",
        state: "Huila",
        zone_type: "barrio",
        zone_name: "",
        address_line: "",
        formatted_address: "",
        mapbox_place_id: "",
        property_type: "casa",
        block: "",
        tower: "",
        floor: "",
        apartment: "",
        reference: "",
        latitude: "",
        longitude: "",
        source: "manual",
    });

    const [loading, setLoading] = useState(false);
    const [checkingCoverage, setCheckingCoverage] = useState(false);
    const [error, setError] = useState("");
    const [coverage, setCoverage] = useState(null);

    const canUseMapbox = useMemo(() => !!mapboxToken, [mapboxToken]);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({
            ...prev,
            [name]: value,
        }));
    };

    const handleAutofillRetrieve = (res) => {
        const feature = res?.features?.[0];
        if (!feature) return;

        const props = feature.properties || {};
        const coords = feature.geometry?.coordinates || [];

        setForm((prev) => ({
            ...prev,
            address_line:
                props.address_line1 ||
                props.full_address ||
                prev.address_line,
            formatted_address: props.full_address || "",
            mapbox_place_id: feature.id || "",
            city: props.place || prev.city,
            state: props.region || prev.state,
            zone_name: props.neighborhood || prev.zone_name,
            latitude: coords[1] ?? "",
            longitude: coords[0] ?? "",
            source: "mapbox",
        }));
    };

    const detectLocation = async () => {
        setError("");

        if (!navigator.geolocation) {
            setError("Tu navegador no soporta geolocalización.");
            return;
        }

        navigator.geolocation.getCurrentPosition(
            async (position) => {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                try {
                    const response = await axios.post("/geo/reverse-geocode", {
                        latitude,
                        longitude,
                    });

                    const feature = response?.data?.features?.[0];
                    const props = feature?.properties || {};

                    setForm((prev) => ({
                        ...prev,
                        latitude,
                        longitude,
                        city: props.place || prev.city,
                        state: props.region || prev.state,
                        zone_name: props.neighborhood || prev.zone_name,
                        address_line:
                            props.address_line1 ||
                            props.full_address ||
                            prev.address_line,
                        formatted_address: props.full_address || "",
                        mapbox_place_id: feature?.id || "",
                        source: "gps",
                    }));
                } catch {
                    setForm((prev) => ({
                        ...prev,
                        latitude,
                        longitude,
                        source: "gps",
                    }));
                }
            },
            () => {
                setError("No fue posible obtener tu ubicación actual.");
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0,
            }
        );
    };

    const validateCoverage = async () => {
        setCheckingCoverage(true);
        setError("");
        setCoverage(null);

        try {
            const response = await axios.post("/geo/validate-address", {
                city: form.city,
                state: form.state,
                zone_type: form.zone_type,
                zone_name: form.zone_name,
                address_line: form.address_line,
                latitude: form.latitude || null,
                longitude: form.longitude || null,
            });

            setCoverage(response.data);
        } catch (err) {
            setCoverage(err?.response?.data?.coverage || null);
            setError(
                err?.response?.data?.message ||
                    "No se pudo validar la cobertura."
            );
        } finally {
            setCheckingCoverage(false);
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError("");

        try {
            const response = await axios.post("/register/address", form);
            window.location.href = response.data.redirect;
        } catch (err) {
            setError(
                err?.response?.data?.message ||
                    "No se pudo guardar la dirección."
            );
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-gray-50 flex items-center justify-center px-4 py-8">
            <div className="w-full max-w-5xl bg-white rounded-3xl shadow-lg p-8">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-2">
                    Dirección principal
                </h1>

                <p className="text-gray-500 mb-6">
                    Ingresa tu dirección manualmente o usa Mapbox para ubicarla.
                </p>

                {error && (
                    <div className="mb-4 rounded-xl bg-red-50 text-red-700 px-4 py-3">
                        {error}
                    </div>
                )}

                {coverage?.covered && (
                    <div className="mb-4 rounded-xl bg-green-50 text-green-700 px-4 py-3">
                        Cobertura disponible en <strong>{coverage.delivery_zone_name}</strong>.
                        {coverage.delivery_fee !== null && (
                            <span> Domicilio: ${Number(coverage.delivery_fee).toLocaleString("es-CO")}</span>
                        )}
                        {(coverage.estimated_time_min || coverage.estimated_time_max) && (
                            <span>
                                {" "}
                                · Tiempo estimado: {coverage.estimated_time_min} - {coverage.estimated_time_max} min
                            </span>
                        )}
                    </div>
                )}

                <div className="flex flex-wrap gap-3 mb-6">
                    <button
                        type="button"
                        onClick={detectLocation}
                        className="px-4 py-3 rounded-xl border border-gray-300 font-medium"
                    >
                        Usar mi ubicación actual
                    </button>

                    <button
                        type="button"
                        onClick={validateCoverage}
                        disabled={checkingCoverage}
                        className="px-4 py-3 rounded-xl bg-black text-white font-medium"
                    >
                        {checkingCoverage ? "Validando..." : "Validar cobertura"}
                    </button>
                </div>

                <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label className="block text-sm font-medium mb-2">Etiqueta</label>
                        <select
                            name="label"
                            value={form.label}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        >
                            <option value="Principal">Principal</option>
                            <option value="Casa">Casa</option>
                            <option value="Trabajo">Trabajo</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Tipo de inmueble</label>
                        <select
                            name="property_type"
                            value={form.property_type}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        >
                            <option value="casa">Casa</option>
                            <option value="apartamento">Apartamento</option>
                            <option value="local">Local</option>
                            <option value="oficina">Oficina</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Nombre de quien recibe</label>
                        <input
                            type="text"
                            name="recipient_name"
                            value={form.recipient_name}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Teléfono de contacto</label>
                        <input
                            type="text"
                            name="phone"
                            value={form.phone}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        />
                    </div>

                    <div className="md:col-span-2">
                        <label className="block text-sm font-medium mb-2">Buscar dirección</label>

                        {canUseMapbox ? (
                            <AddressAutofill
                                accessToken={mapboxToken}
                                options={{
                                    country: "CO",
                                    language: "es",
                                }}
                                onRetrieve={handleAutofillRetrieve}
                            >
                                <input
                                    autoComplete="street-address"
                                    className="w-full rounded-xl border px-4 py-3"
                                    placeholder="Busca tu dirección con Mapbox"
                                />
                            </AddressAutofill>
                        ) : (
                            <div className="rounded-xl bg-yellow-50 text-yellow-700 px-4 py-3">
                                No se detectó VITE_MAPBOX_PUBLIC_TOKEN. Puedes seguir manualmente.
                            </div>
                        )}
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Ciudad</label>
                        <input
                            type="text"
                            name="city"
                            value={form.city}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                            required
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Departamento</label>
                        <input
                            type="text"
                            name="state"
                            value={form.state}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Tipo de zona</label>
                        <select
                            name="zone_type"
                            value={form.zone_type}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        >
                            <option value="barrio">Barrio</option>
                            <option value="unidad">Unidad residencial</option>
                            <option value="sector">Sector</option>
                            <option value="vereda">Vereda</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Barrio / zona</label>
                        <input
                            type="text"
                            name="zone_name"
                            value={form.zone_name}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        />
                    </div>

                    <div className="md:col-span-2">
                        <label className="block text-sm font-medium mb-2">Dirección</label>
                        <input
                            type="text"
                            name="address_line"
                            value={form.address_line}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                            required
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Bloque</label>
                        <input
                            type="text"
                            name="block"
                            value={form.block}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Torre</label>
                        <input
                            type="text"
                            name="tower"
                            value={form.tower}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Piso</label>
                        <input
                            type="text"
                            name="floor"
                            value={form.floor}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">Apartamento</label>
                        <input
                            type="text"
                            name="apartment"
                            value={form.apartment}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        />
                    </div>

                    <div className="md:col-span-2">
                        <label className="block text-sm font-medium mb-2">Referencia</label>
                        <input
                            type="text"
                            name="reference"
                            value={form.reference}
                            onChange={handleChange}
                            className="w-full rounded-xl border px-4 py-3"
                        />
                    </div>

                    <input type="hidden" name="formatted_address" value={form.formatted_address} />
                    <input type="hidden" name="mapbox_place_id" value={form.mapbox_place_id} />
                    <input type="hidden" name="latitude" value={form.latitude} />
                    <input type="hidden" name="longitude" value={form.longitude} />
                    <input type="hidden" name="source" value={form.source} />

                    <div className="md:col-span-2">
                        <button
                            type="submit"
                            disabled={loading}
                            className="w-full bg-red-700 text-white py-3 rounded-xl font-semibold"
                        >
                            {loading ? "Guardando..." : "Continuar"}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}