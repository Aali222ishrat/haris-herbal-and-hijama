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
         Schema::create('clinic_payments', function (Blueprint $table) {

        $table->id();

        // Appointment Relation
        $table->foreignId('appointment_id')
              ->constrained()
              ->cascadeOnDelete();

        // Invoice
        $table->string('invoice_no')->unique();

        // Payment
        $table->decimal('amount', 10, 2);

        $table->enum('payment_method', [
            'cash',
            'jazzcash',
            'easypaisa',
            'bank'
        ])->default('cash');

        $table->enum('status', [
            'pending',
            'paid'
        ])->default('pending');

        $table->text('notes')->nullable();

        $table->timestamp('paid_at')->nullable();

        $table->timestamps();

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinic_payments');
    }
};
