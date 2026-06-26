import { useState } from "react";
import axios from "axios";

export default function VerifyEmailStep({ initialEmail = "" }) {
    const [email] = useState(initialEmail);
    const [code, setCode] = useState("");
    const [loading, setLoading] = useState(false);
    const [message, setMessage] = useState("");
    const [error, setError] = useState("");

    const handleVerify = async (e) => {
        e.preventDefault();
        setLoading(true);
        setMessage("");
        setError("");

        try {
            const response = await axios.post("/register/verify-email-otp", {
                email,
                code,
            });

            setMessage("Correo validado correctamente.");

            setTimeout(() => {
                window.location.href = response.data.redirect;
            }, 800);
        } catch (err) {
            setError(
                err?.response?.data?.message ||
                "El código no es válido o ya expiró."
            );
        } finally {
            setLoading(false);
        }
    };

    const handleResend = async () => {
        setLoading(true);
        setMessage("");
        setError("");

        try {
            await axios.post("/register/send-email-otp", { email });
            setMessage("Te enviamos un nuevo código.");
        } catch (err) {
            setError(
                err?.response?.data?.message ||
                "No se pudo reenviar el código."
            );
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-gray-50 flex items-center justify-center px-4">
            <div className="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-2">
                    Verifica tu correo
                </h1>

                <p className="text-gray-500 mb-6">
                    Ingresa el código que enviamos a tu correo electrónico.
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

                <form onSubmit={handleVerify} className="space-y-5">
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Correo electrónico
                        </label>
                        <input
                            type="email"
                            value={email}
                            readOnly
                            className="w-full rounded-xl border border-gray-200 bg-gray-100 px-4 py-3 text-gray-500"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                            Código de verificación
                        </label>
                        <input
                            type="text"
                            value={code}
                            onChange={(e) => setCode(e.target.value)}
                            placeholder="123456"
                            maxLength={6}
                            className="w-full rounded-xl border border-gray-300 px-4 py-3 tracking-[0.4em] text-center text-xl focus:outline-none focus:ring-2 focus:ring-red-500"
                            required
                        />
                    </div>

                    <button
                        type="submit"
                        disabled={loading || !email}
                        className="w-full bg-red-700 text-white py-3 rounded-xl font-semibold hover:bg-red-800 transition disabled:opacity-60"
                    >
                        {loading ? "Validando..." : "Validar correo"}
                    </button>
                </form>

                <button
                    type="button"
                    onClick={handleResend}
                    disabled={loading || !email}
                    className="w-full mt-4 text-red-700 font-medium hover:underline disabled:opacity-60"
                >
                    Reenviar código
                </button>
            </div>
        </div>
    );
}