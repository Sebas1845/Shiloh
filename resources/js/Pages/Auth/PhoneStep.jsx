import { useState } from "react";
import axios from "axios";

export default function PhoneStep({ initialEmail = "" }) {
    const [form, setForm] = useState({
        email: initialEmail,
        phone: "",
    });

    const [loading, setLoading] = useState(false);
    const [error, setError] = useState("");

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError("");

        try {
            const response = await axios.post("/register/phone", form);
            window.location.href = response.data.redirect;
        } catch (err) {
            setError(
                err?.response?.data?.message ||
                    "No se pudo guardar el teléfono."
            );
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-gray-50 flex items-center justify-center px-4">
            <div className="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-2">
                    Tu número
                </h1>
                <p className="text-gray-500 mb-6">
                    Déjanos un número de contacto para validarlo por SMS.
                </p>

                {error && (
                    <div className="mb-4 rounded-xl bg-red-50 text-red-700 px-4 py-3">
                        {error}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="space-y-5">
                    <div>
                        <label className="block text-sm font-medium mb-2">
                            Teléfono
                        </label>
                        <input
                            type="text"
                            value={form.phone}
                            onChange={(e) => setForm({ ...form, phone: e.target.value })}
                            className="w-full rounded-xl border px-4 py-3"
                            required
                        />
                    </div>

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full bg-red-700 text-white py-3 rounded-xl font-semibold"
                    >
                        {loading ? "Enviando código..." : "Enviar código"}
                    </button>
                </form>
            </div>
        </div>
    );
}