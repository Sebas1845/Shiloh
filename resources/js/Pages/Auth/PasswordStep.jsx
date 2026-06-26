import { useState } from "react";
import axios from "axios";

export default function PasswordStep({ initialEmail = "" }) {
    const [form, setForm] = useState({
        email: initialEmail,
        password: "",
        password_confirmation: "",
    });

    const [loading, setLoading] = useState(false);
    const [error, setError] = useState("");
    const [message, setMessage] = useState("");

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError("");
        setMessage("");

        try {
            await axios.post("/register/password", form);
            const response = await axios.post("/register/finalize", {
                email: form.email,
            });

            setMessage("Registro completado correctamente.");

            setTimeout(() => {
                window.location.href = response.data.redirect || "/account";
            }, 900);
        } catch (err) {
            setError(
                err?.response?.data?.message ||
                    "No se pudo completar el registro."
            );
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-gray-50 flex items-center justify-center px-4">
            <div className="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-2">
                    Crea tu contraseña
                </h1>
                <p className="text-gray-500 mb-6">
                    Ya casi. Deja lista tu clave para entrar más rápido la próxima vez.
                </p>

                {message && (
                    <div className="mb-4 rounded-xl bg-green-50 text-green-700 px-4 py-3">
                        {message}
                    </div>
                )}

                {error && (
                    <div className="mb-4 rounded-xl bg-red-50 text-red-700 px-4 py-3">
                        {error}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="space-y-5">
                    <div>
                        <label className="block text-sm font-medium mb-2">Contraseña</label>
                        <input
                            type="password"
                            value={form.password}
                            onChange={(e) => setForm({ ...form, password: e.target.value })}
                            className="w-full rounded-xl border px-4 py-3"
                            required
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium mb-2">
                            Confirmar contraseña
                        </label>
                        <input
                            type="password"
                            value={form.password_confirmation}
                            onChange={(e) =>
                                setForm({
                                    ...form,
                                    password_confirmation: e.target.value,
                                })
                            }
                            className="w-full rounded-xl border px-4 py-3"
                            required
                        />
                    </div>

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full bg-red-700 text-white py-3 rounded-xl font-semibold"
                    >
                        {loading ? "Finalizando..." : "Finalizar registro"}
                    </button>
                </form>
            </div>
        </div>
    );
}