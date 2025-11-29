<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Borramos la tabla si existe
        Schema::dropIfExists('vaccine_reminders');

        // La creamos BIEN con todas las columnas que usa el controlador
        Schema::create('vaccine_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('pet_id')->constrained('pets')->onDelete('cascade');

            $table->string('vaccine_name');
            $table->date('date');
            $table->time('time')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccine_reminders');
    }
};
