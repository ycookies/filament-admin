<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeNav extends Model
{
    use SoftDeletes;

    protected $table = 'home_nav';

    protected $fillable = [
        'seller_id',
        'name',
        'url',
        'open_type',
        'icon_url',
        'sort',
        'status',
        'is_delete',
        'params',
    ];

    protected $casts = [
        'status'    => 'boolean',
        'is_delete' => 'boolean',
        'sort'      => 'integer',
        'params'    => 'array',
    ];
}

