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
        Schema::create('orders', function (Blueprint $table) {

            $table->id();

            // Customer Information
            $table->string('order_no')->unique();

            $table->string('customer_name');

            $table->string('phone');

            $table->string('email')->nullable();

            $table->string('city');

            $table->text('address');

            $table->text('notes')->nullable();

            // Payment
            $table->enum('payment_method', [
                'cod',
                'jazzcash',
                'easypaisa',
                'bank'
            ])->default('cod');

            $table->enum('payment_status', [
                'pending',
                'paid'
            ])->default('pending');

            // Order Status
            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'on_the_way',
                'delivered',
                'cancelled'
            ])->default('pending');

            // Totals
            $table->decimal('subtotal',10,2);

            $table->decimal('shipping',10,2)->default(0);

            $table->decimal('total',10,2);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};