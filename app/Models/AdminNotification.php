<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdminNotification extends Model
{
    use HasFactory;

    protected $fillable = [

        'type',

        'title',

        'message',

        'icon',

        'color',

        'reference_id',

        'reference_type',

        'is_read',
        'link',

    ];
}