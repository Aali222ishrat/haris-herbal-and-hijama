<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->string('account_number')->nullable()->after('payment_method');

            $table->string('account_holder')->nullable()->after('account_number');

            $table->string('transaction_id')->nullable()->after('account_holder');

            $table->string('bank_name')->nullable()->after('transaction_id');

        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropColumn([
                'account_number',
                'account_holder',
                'transaction_id',
                'bank_name'
            ]);
        });
    }
};