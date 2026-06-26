import ShopLayout from "@/Layouts/ShopLayout";
import Hero from "@/Components/Hero";
import ProductsGrid from "@/Components/ProductsGrid";

export default function Home() {
  return (
    <ShopLayout>
      <Hero />
      <ProductsGrid />
    </ShopLayout>
  );
}