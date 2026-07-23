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
        Schema::table('products', function (Blueprint $table) {
             $table->boolean('new_arrival')
              ->default(false)
              ->after('featured');

        $table->boolean('best_seller')
              ->default(false)
              ->after('new_arrival');

        $table->boolean('trending')
              ->default(false)
              ->after('best_seller');

        });
    }

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('products', function (Blueprint $table) {

        $table->dropColumn([
            'new_arrival',
            'best_seller',
            'trending'
        ]);

    });
}
};
