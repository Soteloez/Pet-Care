<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Importa el modelo
use Illuminate\Support\Facades\Hash; // Para la contraseña

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Borra los usuarios anteriores para evitar duplicados
        User::truncate();

        // Crea un usuario admin de prueba
        User::create([
            'name' => 'Admin PetCare',
            'email' => 'admin@petcare.com',
            'password' => Hash::make('password') // La contraseña será "password"
        ]);

        // Crea 5 usuarios "falsos" más (opcional)
        User::factory(5)->create();
    }
}
