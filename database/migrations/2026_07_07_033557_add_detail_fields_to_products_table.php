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
            $table->longText('how_to_use')->nullable()->after('description');

        $table->longText('benefits')->nullable()->after('how_to_use');

        $table->string('brand')->nullable()->after('benefits');

        $table->string('weight')->nullable()->after('brand');

        $table->string('made_in')->nullable()->after('weight');

        $table->string('expiry')->nullable()->after('made_in');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
            'how_to_use',
            'benefits',
            'brand',
            'weight',
            'made_in',
            'expiry'
        ]);
        });
    }
};
