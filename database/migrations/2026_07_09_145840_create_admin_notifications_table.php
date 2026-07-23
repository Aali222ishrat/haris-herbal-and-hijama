<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_notifications', function (Blueprint $table) {

            $table->id();

            $table->string('type');
            // order
            // appointment
            // payment
            // inventory
            // contact

            $table->string('title');

            $table->text('message');

            $table->string('icon')->nullable();

            $table->string('color')->default('primary');

            $table->unsignedBigInteger('reference_id')->nullable();

            $table->string('reference_type')->nullable();

            $table->boolean('is_read')->default(false);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');
    }
};