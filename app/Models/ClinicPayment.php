<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicPayment extends Model
{
    use HasFactory;

    protected $fillable = [

        'appointment_id',
        'invoice_no',
        'amount',
        'payment_method',
        'status',
        'notes',
        'paid_at'

    ];
    protected $casts = [
    'paid_at' => 'datetime',
];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}