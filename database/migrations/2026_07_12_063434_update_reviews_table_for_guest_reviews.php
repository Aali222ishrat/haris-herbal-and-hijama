<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {

            // Guest reviews allow
            $table->foreignId('user_id')
                  ->nullable()
                  ->change();

            $table->string('name')->after('user_id');

            $table->string('email')->nullable()->after('name');

        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {

            $table->dropColumn([
                'name',
                'email'
            ]);

            $table->foreignId('user_id')
                  ->nullable(false)
                  ->change();

        });
    }
};