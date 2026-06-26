import { useState } from "react";
import axios from "axios";

export default function LoginStep() {
    const [form, setForm] = useState({
        email: "",
        password: "",
    });

    const [loading, setLoading] = useState(false);
    const [error, setError] = useState("");

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError("");

        try {
            const response = await axios.post("/login", form);
            window.location.href = response.data.redirect || "/account";
        } catch (err) {
            setError(err?.response?.data?.message || "No se pudo iniciar sesión.");
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-gray-50 flex items-center justify-center px-4">
            <div className="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-2">
                    Iniciar sesión
                </h1>
                <p className="text-gray-500 mb-6">
                    Entra a tu cuenta y sigue pidiendo sin dar tanta vuelta.
                </p>

                {error && (
                    <div className="mb-4 rounded-xl bg-red-50 text-red-700 px-4 py-3">
                        {error}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="space-y-5">
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Correo electrónico
                        </label>
                        <input
                            type="email"
                            value={form.email}
                            onChange={(e) => setForm({ ...form, email: e.target.value })}
                            className="w-full rounded-xl border border-gray-300 px-4 py-3"
                            required
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Contraseña
                        </label>
                        <input
                            type="password"
                            value={form.password}
                            onChange={(e) => setForm({ ...form, password: e.target.value })}
                            className="w-full rounded-xl border border-gray-300 px-4 py-3"
                            required
                        />
                    </div>

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full bg-red-700 text-white py-3 rounded-xl font-semibold hover:bg-red-800 transition disabled:opacity-60"
                    >
                        {loading ? "Entrando..." : "Entrar"}
                    </button>
                </form>

                <div className="mt-6 text-center">
                    <p className="text-sm text-gray-500">
                        ¿Aún no haces parte de este parche?
                    </p>
                    <a
                        href="/register"
                        className="inline-block mt-2 text-red-700 font-semibold hover:underline"
                    >
                        Crear cuenta
                    </a>
                </div>
            </div>
        </div>
    );
}