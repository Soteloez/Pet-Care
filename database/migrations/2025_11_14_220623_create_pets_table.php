<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();

            // Dueño de la mascota
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->string('nombre');
            $table->string('especie');
            $table->string('genero')->nullable();
            $table->string('raza')->nullable();

            $table->date('fecha_nacimiento')->nullable();
            $table->float('peso')->nullable();
            $table->string('color')->nullable();

            $table->text('notas')->nullable();

            $table->string('image_url')->nullable(); // FOTO

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
