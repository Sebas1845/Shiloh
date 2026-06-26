import { useState } from "react";
import axios from "axios";

export default function RegisterEmailStep() {
    const [email, setEmail] = useState("");
    const [loading, setLoading] = useState(false);
    const [message, setMessage] = useState("");
    const [error, setError] = useState("");

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setMessage("");
        setError("");

        try {
            await axios.post("/register/send-email-otp", { email });

            setMessage("Te enviamos un código de verificación a tu correo.");

            setTimeout(() => {
                window.location.href = `/register/verify-email?email=${encodeURIComponent(email)}`;
            }, 800);
        } catch (err) {
            setError(
                err?.response?.data?.message ||
                "No se pudo enviar el código. Intenta de nuevo."
            );
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-gray-50 flex items-center justify-center px-4">
            <div className="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-2">
                    Crear cuenta
                </h1>
                <p className="text-gray-500 mb-6">
                    Arranquemos con tu correo para verificar que todo va bien.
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
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Correo electrónico
                        </label>
                        <input
                            type="email"
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            placeholder="correo@ejemplo.com"
                            className="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500"
                            required
                        />
                    </div>

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full bg-red-700 text-white py-3 rounded-xl font-semibold hover:bg-red-800 transition disabled:opacity-60"
                    >
                        {loading ? "Enviando..." : "Enviar código"}
                    </button>
                </form>

                <div className="mt-6 text-center">
                    <a href="/login" className="text-sm text-gray-500 hover:underline">
                        Ya tengo cuenta
                    </a>
                </div>
            </div>
        </div>
    );
}