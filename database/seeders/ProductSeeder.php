<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::truncate();

        // Buscar categorías existentes
        $catComida = Category::where('slug', 'comida')->first();
        $catJuguetes = Category::where('slug', 'juguetes')->first();
        $catAccesorios = Category::where('slug', 'accesorios')->first();


        // Producto 1 - Comida
        Product::create([
            'name' => 'Alimento Premium para Perros',
            'description' => 'Alimento completo y balanceado para perros adultos.',
            'price' => 49.99,
            'sale_price' => 35.99,
            'stock' => 40,
            'image_url' => 'https://images.unsplash.com/photo-1684882726821-2999db517441?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
            'category_id' => $catComida?->id
        ]);

        // Producto 2 - Juguete
        Product::create([
            'name' => 'Juguete Interactivo para Gatos',
            'description' => 'Juguete inteligente para estimulación felina.',
            'price' => 19.99,
            'sale_price' => 12.99,
            'stock' => 55,
            'image_url' => 'https://images.unsplash.com/photo-1622988464597-bb65ec55abca?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
            'category_id' => $catJuguetes?->id
        ]);



        // Producto 3 - Accesorios
        Product::create([
            'name' => 'Collar Ajustable con Correa',
            'description' => 'Collar resistente y correa para paseos seguros.',
            'price' => 18.99,
            'sale_price' => null,
            'stock' => 70,
            'image_url' => 'https://images.unsplash.com/photo-1577447278822-37801be21738?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
            'category_id' => $catAccesorios?->id
        ]);

        // Producto 4 - Accesorios
        Product::create([
            'name' => 'Cama Suave Premium',
            'description' => 'Cama acolchada de lujo para mascotas.',
            'price' => 45.99,
            'sale_price' => null,
            'stock' => 25,
            'image_url' => 'https://images.unsplash.com/photo-1676374024221-318172d3671a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
            'category_id' => $catAccesorios?->id
        ]);

        // Producto 5 - Higiene (METEMOS EN ACCESORIOS)
        Product::create([
            'name' => 'Shampoo Natural',
            'description' => 'Shampoo suave con ingredientes naturales.',
            'price' => 14.99,
            'sale_price' => null,
            'stock' => 120,
            'image_url' => 'https://images.unsplash.com/photo-1608571899793-a1c0c27a7555?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
            'category_id' => $catAccesorios?->id
        ]);

        // Producto 6 - Accesorios
        Product::create([
            'name' => 'Transportadora de Viaje',
            'description' => 'Maleta transportadora cómoda y resistente.',
            'price' => 32.99,
            'sale_price' => null,
            'stock' => 40,
            'image_url' => 'https://images.unsplash.com/photo-1565612963214-fb519d7e2f53?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
            'category_id' => $catAccesorios?->id
        ]);



        // Producto 7 - Comida
        Product::create([
            'name' => 'Snacks y Treats Premium',
            'description' => 'Snacks nutritivos y deliciosos para mascotas.',
            'price' => 9.99,
            'sale_price' => null,
            'stock' => 100,
            'image_url' => 'https://images.unsplash.com/photo-1739397640322-99ebe5c6cd20?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
            'category_id' => $catComida?->id
        ]);

        // Producto 8 - Accesorios
        Product::create([
            'name' => 'Comedero Doble',
            'description' => 'Comedero doble de acero inoxidable.',
            'price' => 24.99,
            'sale_price' => null,
            'stock' => 65,
            'image_url' => 'https://images.unsplash.com/photo-1734654901149-02a9a5f7993b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
            'category_id' => $catAccesorios?->id
        ]);
    }
}