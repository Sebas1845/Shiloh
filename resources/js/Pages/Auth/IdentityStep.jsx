import { useState } from "react";
import axios from "axios";

export default function IdentityStep({ initialEmail = "" }) {
    const [form, setForm] = useState({
        email: initialEmail,
        name: "",
        document_type: "CC",
        document_number: "",
    });

    const [loading, setLoading] = useState(false);
    const [error, setError] = useState("");

    const handleChange = (e) => {
        setForm({
            ...form,
            [e.target.name]: e.target.value,
        });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError("");

        try {
            const response = await axios.post("/register/identity", form);
            window.location.href = response.data.redirect;
        } catch (err) {
            setError(
                err?.response?.data?.message ||
                    "No se pudieron guardar tus datos."
            );
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-gray-50 flex items-center justify-center px-4">
            <div className="w-full max-w-lg bg-white rounded-3xl shadow-lg p-8">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-2">
                    Tus datos
                </h1>
                <p className="text-gray-500 mb-6">
                    Sigamos con tu nombre y documento.
                </p>

                {error && (
                    <div className="mb-4 rounded-xl bg-red-50 text-red-700 px-4 py-3">
                        {error}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div className="md:col-span-2">
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Correo
                        </label>
                        <input
                            type="email"
                            value={form.email}
                            readOnly
                            className="w-full rounded-xl border border-gray-200 bg-gray-100 px-4 py-3 text-gray-500"
                        />
                    </div>

                    <div className="md:col-span-2">
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Nombre completo
                        </label>
                        <input
                            type="text"
                            name="name"
                            value={form.name}
                            onChange={handleChange}
                            className="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500"
                            required
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Tipo de documento
                        </label>
                        <select
                            name="document_type"
                            value={form.document_type}
                            onChange={handleChange}
                            className="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500"
                        >
                            <option value="CC">CC</option>
                            <option value="CE">CE</option>
                            <option value="PP">Pasaporte</option>
                        </select>
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Número de documento
                        </label>
                        <input
                            type="text"
                            name="document_number"
                            value={form.document_number}
                            onChange={handleChange}
                            className="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500"
                            required
                        />
                    </div>

                    <div className="md:col-span-2">
                        <button
                            type="submit"
                            disabled={loading}
                            className="w-full bg-red-700 text-white py-3 rounded-xl font-semibold hover:bg-red-800 transition disabled:opacity-60"
                        >
                            {loading ? "Guardando..." : "Continuar"}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}