<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('products', function (Blueprint $table) {
        $table->string('main_category')->nullable(); // comida/juguetes/etc
        $table->string('animal')->nullable();        // perro, gato, otros
        $table->string('edad')->nullable();          // cachorro, adulto
        $table->integer('peso')->nullable();         // 1,5,10,15
    });
}

public function down()
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['main_category', 'animal', 'edad', 'peso']);
    });
}

};
