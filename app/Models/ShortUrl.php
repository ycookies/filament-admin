<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    protected $table = 'short_url';

    protected $fillable = [
        'seller_id',
        'chouqian_id',
        'code',
        'full_url',
        'auth_url',
        'short_url',
    ];
}

