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
    Schema::table('website_settings', function (Blueprint $table) {

        $table->string('facebook2')->nullable()->after('facebook');

        $table->string('tiktok')->nullable()->after('instagram');

        $table->string('tiktok2')->nullable()->after('tiktok');

    });
}

public function down(): void
{
    Schema::table('website_settings', function (Blueprint $table) {

        $table->dropColumn([
            'facebook2',
            'tiktok',
            'tiktok2'
        ]);

    });
}
};
