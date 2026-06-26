import { usePage, Link } from "@inertiajs/react";

export default function Account() {
    const customer = usePage().props.auth?.customer;

    return (
        <div className="min-h-screen bg-gray-50 pt-28 px-4">
            <div className="max-w-4xl mx-auto">
                <div className="bg-white rounded-3xl shadow-lg p-8">
                    <h1 className="text-3xl font-extrabold text-gray-900 mb-2">
                        Mi cuenta
                    </h1>
                    <p className="text-gray-500 mb-8">
                        Aquí puedes revisar tus datos, direcciones y pedidos.
                    </p>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div className="rounded-2xl border border-gray-200 p-5">
                            <p className="text-sm text-gray-500 mb-1">Nombre</p>
                            <p className="font-semibold text-gray-900">
                                {customer?.name || "Sin nombre"}
                            </p>
                        </div>

                        <div className="rounded-2xl border border-gray-200 p-5">
                            <p className="text-sm text-gray-500 mb-1">Correo</p>
                            <p className="font-semibold text-gray-900">
                                {customer?.email || "Sin correo"}
                            </p>
                        </div>

                        <div className="rounded-2xl border border-gray-200 p-5">
                            <p className="text-sm text-gray-500 mb-1">Teléfono</p>
                            <p className="font-semibold text-gray-900">
                                {customer?.phone || "Sin teléfono"}
                            </p>
                        </div>

                        <div className="rounded-2xl border border-gray-200 p-5">
                            <p className="text-sm text-gray-500 mb-1">Documento</p>
                            <p className="font-semibold text-gray-900">
                                {customer?.document_type && customer?.document_number
                                    ? `${customer.document_type} ${customer.document_number}`
                                    : "Sin documento"}
                            </p>
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
                        <Link
                            href="/orders"
                            className="rounded-2xl bg-red-700 text-white px-5 py-4 font-semibold text-center hover:bg-red-800 transition"
                        >
                            Ver pedidos
                        </Link>

                        <Link
                            href="/addresses"
                            className="rounded-2xl border border-red-700 text-red-700 px-5 py-4 font-semibold text-center hover:bg-red-50 transition"
                        >
                            Mis direcciones
                        </Link>

                        <Link
                            href="/menu"
                            className="rounded-2xl border border-gray-300 text-gray-700 px-5 py-4 font-semibold text-center hover:bg-gray-50 transition"
                        >
                            Ir al menú
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    );
}