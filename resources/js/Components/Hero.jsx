export default function Hero() {
    return (
        <section className="bg-gradient-to-r from-red-800 to-red-700 text-white py-28">
            <div className="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

                <div>
                    <h1 className="text-5xl md:text-6xl font-extrabold leading-tight">
                        Hamburguesas
                        <span className="block text-yellow-400">
                            que enamoran
                        </span>
                    </h1>

                    <p className="mt-6 text-lg text-red-100">
                        Sabor auténtico, ingredientes frescos y entrega rápida.
                    </p>

                    <button className="mt-8 bg-yellow-400 text-black font-bold px-8 py-4 rounded-2xl hover:scale-105 transition">
                        Ver Menú
                    </button>
                </div>

                <div>
                    <img
                        src="https://images.unsplash.com/photo-1550547660-d9450f859349"
                        className="rounded-3xl shadow-2xl"
                    />
                </div>

            </div>
        </section>
    );
}