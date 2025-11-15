<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User; // ¡Importante!

class PetFactory extends Factory
{
    /**
     * Define el estado por defecto del modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
         
            'user_id' => User::all()->random()->id,
            'name' => fake()->firstName(), // Ej: 'Firulais', 'Luna'
            'species' => fake()->randomElement(['Perro', 'Gato']),
            'breed' => fake()->randomElement(['Mestizo', 'Labrador', 'Siames', 'Criollo']),
            'birth_date' => fake()->dateTimeBetween('-10 years', '-1 year'),
        ];
    }
}