<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // Importa el modelo

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::truncate(); // Borra las categorías anteriores

        Category::create(['name' => 'Comida', 'slug' => 'comida']);
        Category::create(['name' => 'Juguetes', 'slug' => 'juguetes']);
        Category::create(['name' => 'Accesorios', 'slug' => 'accesorios']);
        Category::create(['name' => 'Higiene', 'slug' => 'higiene']);
    }
}
