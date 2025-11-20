<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $table = 'ad';

    protected $fillable = [
        'store_id',
        'title',
        'logo',
        'status',
        'src',
        'orderby',
        'uniacid',
        'type',
        'wb_src',
        'state',
        'appid',
    ];

    protected $casts = [
        'status'  => 'integer',
        'orderby' => 'integer',
        'type'    => 'integer',
        'state'   => 'integer',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
}

