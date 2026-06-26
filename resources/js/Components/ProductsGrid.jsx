import ProductCard from "./ProductCard";

export default function ProductsGrid() {

    const products = [
        {
            id: 1,
            name: "Shiloh Clásica",
            description: "Carne 100% res, queso cheddar y salsa especial.",
            price: "18.000",
            image: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd"
        },
        {
            id: 2,
            name: "Shiloh Doble",
            description: "Doble carne, doble queso, máximo sabor.",
            price: "24.000",
            image: "https://images.unsplash.com/photo-1550317138-10000687a72b"
        },
        {
            id: 3,
            name: "Shiloh BBQ",
            description: "Tocino crujiente y salsa BBQ artesanal.",
            price: "22.000",
            image: "https://images.unsplash.com/photo-1553979459-d2229ba7433b"
        },
    ];

    return (
        <section className="py-20 bg-gray-50">
            <div className="max-w-7xl mx-auto px-6">

                <h2 className="text-4xl font-bold mb-12 text-center">
                    Nuestro Menú
                </h2>

                <div className="grid md:grid-cols-3 gap-10">
                    {products.map(product => (
                        <ProductCard key={product.id} product={product} />
                    ))}
                </div>

            </div>
        </section>
    );
}