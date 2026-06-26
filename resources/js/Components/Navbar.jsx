import { useState } from "react";
import { Link } from "@inertiajs/react";

export default function Navbar({ customer = null }) {
    const [menuOpen, setMenuOpen] = useState(false);

    return (
        <header className="fixed top-0 w-full bg-white shadow-sm z-50">
            <div className="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <Link
                    href="/"
                    className="text-2xl font-extrabold tracking-wide text-red-700"
                >
                    SHILOH
                </Link>

                <nav className="hidden md:flex gap-10 font-medium text-gray-700">
                    <Link href="/" className="hover:text-red-600 transition">
                        Inicio
                    </Link>
                    <Link href="/menu" className="hover:text-red-600 transition">
                        Menú
                    </Link>
                    <Link href="/promotions" className="hover:text-red-600 transition">
                        Promociones
                    </Link>
                </nav>

                <div className="flex items-center gap-3">
                    {!customer ? (
                        <>
                            <Link
                                href="/login"
                                className="border border-red-700 text-red-700 px-5 py-2 rounded-xl hover:bg-red-50 transition"
                            >
                                Ingresar
                            </Link>

                            <Link
                                href="/menu"
                                className="bg-red-700 text-white px-6 py-2 rounded-xl hover:bg-red-800 transition shadow"
                            >
                                Ordenar
                            </Link>
                        </>
                    ) : (
                        <div className="relative">
                            <button
                                onClick={() => setMenuOpen(!menuOpen)}
                                className="flex items-center gap-3 bg-red-50 border border-red-200 px-4 py-2 rounded-xl hover:bg-red-100 transition"
                            >
                                <div className="w-9 h-9 rounded-full bg-red-700 text-white flex items-center justify-center font-bold">
                                    {customer.name?.charAt(0)?.toUpperCase() || "C"}
                                </div>

                                <div className="text-left">
                                    <p className="text-sm text-gray-500">Hola,</p>
                                    <p className="font-semibold text-gray-800">
                                        {customer.name || "Cliente"}
                                    </p>
                                </div>
                            </button>

                            {menuOpen && (
                                <div className="absolute right-0 mt-3 w-56 bg-white border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
                                    <Link
                                        href="/account"
                                        className="block px-4 py-3 text-gray-700 hover:bg-gray-50"
                                    >
                                        Mi cuenta
                                    </Link>

                                    <Link
                                        href="/orders"
                                        className="block px-4 py-3 text-gray-700 hover:bg-gray-50"
                                    >
                                        Mis pedidos
                                    </Link>

                                    <Link
                                        href="/addresses"
                                        className="block px-4 py-3 text-gray-700 hover:bg-gray-50"
                                    >
                                        Mis direcciones
                                    </Link>

                                    <Link
                                        href="/customer/logout"
                                        method="post"
                                        as="button"
                                        className="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50"
                                    >
                                        Cerrar sesión
                                    </Link>
                                </div>
                            )}
                        </div>
                    )}
                </div>
            </div>
        </header>
    );
}