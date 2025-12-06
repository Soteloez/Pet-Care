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

            // Género (Macho / Hembra)
            $table->string('gender')->nullable()->after('birth_date');

            // Peso en kg
            $table->decimal('weight', 5, 2)->nullable()->after('gender');

            // Color
            $table->string('color')->nullable()->after('weight');

            // Notas adicionales
            $table->text('notes')->nullable()->after('color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->dropColumn(['gender', 'weight', 'color', 'notes']);
        });
    }
};