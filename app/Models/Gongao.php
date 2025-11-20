<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gongao extends Model
{
    protected $table = 'gongao';

    protected $fillable = [
        'store_id',
        'gongao_title',
        'gongao_img',
        'gongao_infos',
        'haibao_url',
        'status',
        'view_num',
    ];

    protected $casts = [
        'gongao_img' => 'array',
        'status'     => 'boolean',
        'view_num'   => 'integer',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
}

