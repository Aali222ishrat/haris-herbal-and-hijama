<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
       'phone',
    'email',
    'address',

    'facebook',
    'facebook2',

    'instagram',

    'tiktok',
    'tiktok2',

    'youtube',
    'whatsapp',
    ];
}