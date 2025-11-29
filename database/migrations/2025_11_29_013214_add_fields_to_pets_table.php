<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            // 👇 Campos nuevos DESPUÉS de birth_date
            $table->decimal('weight', 5, 2)->nullable()->after('birth_date'); // Peso en kg
            $table->string('color')->nullable()->after('weight');             // Color
            $table->text('notes')->nullable()->after('color');               // Notas
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->dropColumn(['weight', 'color', 'notes']);
        });
    }
};
