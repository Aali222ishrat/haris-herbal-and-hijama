<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {

            $table->string('hijama_treatment')->nullable()->after('appointment_type');

            $table->string('body_area')->nullable()->after('hijama_treatment');

        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {

            $table->dropColumn([
                'hijama_treatment',
                'body_area'
            ]);

        });
    }
};
