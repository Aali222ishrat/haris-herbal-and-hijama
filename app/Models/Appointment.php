<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [

        'patient_name',
        'age',
        'gender',
        'phone',
        'email',
        'appointment_type',
        'department',
        'appointment_date',
        'appointment_time',
        'problem',
        'doctor_notes',
        'status',
        'hijama_treatment',
'body_area',

    ];

    public function clinicPayment()
{
    return $this->hasOne(ClinicPayment::class);
}
}