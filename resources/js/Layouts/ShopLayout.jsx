import Navbar from "@/Components/Navbar";
import CartDrawer from "@/Components/CartDrawer";

export default function ShopLayout({ children }) {
    return (
        <div className="min-h-screen bg-gray-50 text-gray-900">
            <Navbar />

            <main className="pt-20">
                {children}
            </main>

            <CartDrawer />
        </div>
    );
}