<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Help extends Model
{
    protected $table = 'helps';

    protected $fillable = [
        'store_id',
        'user_id',
        'type_id',
        'tuijian',
        'click',
        'title',
        'title_as',
        'contents',
        'writer',
        'keywords',
        'seotitle',
        'description',
        'status',
    ];

    protected $casts = [
        'tuijian' => 'boolean',
        'click'   => 'integer',
        'status'  => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function helpType()
    {
        return $this->belongsTo(HelpType::class, 'type_id');
    }
}

