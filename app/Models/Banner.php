<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use SoftDeletes;

    protected $table = 'banner';

    protected $fillable = [
        'store_id',
        'pic_url',
        'title',
        'page_url',
        'open_type',
        'params',
        'is_active',
        'is_link',
        'sorts',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_link'   => 'boolean',
        'sorts'     => 'integer',
        'params'    => 'array',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
}

