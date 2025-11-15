<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Product;
use App\Models\Order; // ¡Importante!

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Elige un user_id al azar
            'user_id' => User::all()->random()->id,
            'status' => fake()->randomElement(['Procesando', 'Enviado', 'Entregado']),
            'total_amount' => fake()->randomFloat(2, 100, 3000), // Un total entre 100 y 3000
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Order $order) {
            // 1. Elige de 1 a 3 productos al azar
            $products = Product::inRandomOrder()->take(rand(1, 3))->get();

            // 2. Adjúntalos a la tabla pivote 'order_product'
            foreach ($products as $product) {
                $order->products()->attach($product->id, [
                    'quantity' => rand(1, 2),
                    'price' => $product->sale_price ?? $product->price // Usa el precio de oferta si existe
                ]);
            }

            // 3. Actualiza el total real del pedido (para que coincida)
            $order->update(['total_amount' => $order->products->sum(function($p) {
                return $p->pivot->price * $p->pivot->quantity;
            })]);
        });
    }
}
