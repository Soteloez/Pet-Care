<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'main_category')) {
                $table->string('main_category')->nullable()->after('category_id');
            }

            if (!Schema::hasColumn('products', 'animal')) {
                $table->string('animal')->nullable()->after('main_category');
            }

            if (!Schema::hasColumn('products', 'edad')) {
                $table->string('edad')->nullable()->after('animal');
            }

            if (!Schema::hasColumn('products', 'peso')) {
                $table->string('peso')->nullable()->after('edad');
            }

            if (!Schema::hasColumn('products', 'size')) {
                $table->string('size')->nullable()->after('peso');
            }
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'size')) {
                $table->dropColumn('size');
            }
            if (Schema::hasColumn('products', 'peso')) {
                $table->dropColumn('peso');
            }
            if (Schema::hasColumn('products', 'edad')) {
                $table->dropColumn('edad');
            }
            if (Schema::hasColumn('products', 'animal')) {
                $table->dropColumn('animal');
            }
            if (Schema::hasColumn('products', 'main_category')) {
                $table->dropColumn('main_category');
            }
        });
    }
};
