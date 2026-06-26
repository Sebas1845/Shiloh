import { Link } from "@inertiajs/react";

export default function Orders() {
    const orders = []; // luego aquí meterás datos reales

    return (
        <div className="min-h-screen bg-gray-50 pt-28 px-4">
            <div className="max-w-5xl mx-auto">
                <div className="bg-white rounded-3xl shadow-lg p-8">
                    <div className="flex items-center justify-between mb-6">
                        <div>
                            <h1 className="text-3xl font-extrabold text-gray-900">
                                Mis pedidos
                            </h1>
                            <p className="text-gray-500 mt-2">
                                Revisa el historial de pedidos de tu cuenta.
                            </p>
                        </div>

                        <Link
                            href="/menu"
                            className="bg-red-700 text-white px-5 py-3 rounded-xl font-semibold hover:bg-red-800 transition"
                        >
                            Pedir otra vez
                        </Link>
                    </div>

                    {orders.length === 0 ? (
                        <div className="rounded-2xl border border-dashed border-gray-300 p-10 text-center">
                            <h2 className="text-xl font-bold text-gray-900 mb-2">
                                Aún no tienes pedidos
                            </h2>
                            <p className="text-gray-500 mb-6">
                                Cuando hagas tu primer pedido, aparecerá aquí.
                            </p>
                            <Link
                                href="/menu"
                                className="inline-block bg-red-700 text-white px-5 py-3 rounded-xl font-semibold hover:bg-red-800 transition"
                            >
                                Ver menú
                            </Link>
                        </div>
                    ) : (
                        <div className="space-y-4">
                            {orders.map((order) => (
                                <div
                                    key={order.id}
                                    className="rounded-2xl border border-gray-200 p-5"
                                >
                                    Pedido #{order.id}
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}