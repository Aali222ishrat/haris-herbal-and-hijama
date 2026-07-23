<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

   protected $fillable = [

    'order_no',

    'customer_name',
    'phone',
    'email',
    'city',
    'address',
    'notes',

    'payment_method',

    'account_number',
    'account_holder',
    'bank_name',
    'transaction_id',

    'payment_status',
    'status',

    'subtotal',
    'shipping',
    'total',
    'payment_receipt',
    'reject_reason',

];

    // ============================
    // Order Items
    // ============================

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName()
{
    return 'order_no';
}

}