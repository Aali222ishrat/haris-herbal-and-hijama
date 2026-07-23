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
    Schema::create('appointments', function (Blueprint $table) {

        $table->id();

        $table->string('patient_name');

        $table->integer('age');

        $table->enum('gender', ['Male','Female']);

        $table->string('phone');

        $table->string('email')->nullable();

        $table->enum('appointment_type',[
            'In-Clinic Consultation',
            'Online Consultation',
            'Hijama Therapy',
            'Follow-up Visit'
        ]);

        $table->string('department');

        $table->date('appointment_date');

        $table->string('appointment_time');

        $table->text('problem');

        $table->text('doctor_notes')->nullable();

        $table->enum('status',[
            'pending',
            'approved',
            'completed',
            'cancelled'
        ])->default('pending');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
