<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Product; // ¡Importante!

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Elige IDs al azar
            'user_id' => User::all()->random()->id,
            'product_id' => Product::all()->random()->id,
            'rating' => fake()->numberBetween(3, 5), // Calificaciones de 3 a 5 estrellas
            'comment' => fake()->paragraph(), // Un párrafo de texto falso
        ];
    }
}
