<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        
        Schema::table('website_settings', function (Blueprint $table) {

            if (!Schema::hasColumn('website_settings', 'facebook')) {
                $table->string('facebook')->nullable()->after('address');
            }

            if (!Schema::hasColumn('website_settings', 'instagram')) {
                $table->string('instagram')->nullable()->after('facebook');
            }

            if (!Schema::hasColumn('website_settings', 'youtube')) {
                $table->string('youtube')->nullable()->after('instagram');
            }

            if (!Schema::hasColumn('website_settings', 'whatsapp')) {
                $table->string('whatsapp')->nullable()->after('youtube');
            }
        });
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {

            $table->dropColumn([
                'facebook',
                'instagram',
                'youtube',
                'whatsapp'
            ]);

        });

       
    }
};