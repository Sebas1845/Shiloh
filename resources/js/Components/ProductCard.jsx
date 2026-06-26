export default function ProductCard({ product }) {
    return (
        <div className="bg-white rounded-3xl shadow-md hover:shadow-xl transition overflow-hidden">

            <img
                src={product.image}
                className="h-48 w-full object-cover"
            />

            <div className="p-6">
                <h3 className="text-xl font-bold">
                    {product.name}
                </h3>

                <p className="text-gray-500 mt-2 text-sm">
                    {product.description}
                </p>

                <div className="mt-4 flex justify-between items-center">
                    <span className="text-red-700 font-bold text-lg">
                        ${product.price}
                    </span>

                    <button className="bg-red-700 text-white px-4 py-2 rounded-xl hover:bg-red-800 transition">
                        Añadir
                    </button>
                </div>
            </div>

        </div>
    );
}