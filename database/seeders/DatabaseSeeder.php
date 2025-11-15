<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pet;
use App\Models\Review;
use App\Models\Order;
// ¡Ya NO importamos FavoriteFactory!

class DatabaseSeeder extends Seeder
{
    /**
     * Siembra la base de datos de la aplicación.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        Pet::factory(10)->create();
        Review::factory(30)->create();
        Order::factory(15)->create();

        $this->call([
            FavoriteSeeder::class
        ]);
    }
}
