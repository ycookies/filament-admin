<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $table = 'albums';

    protected $fillable = [
        'store_id',
        'album_group_id',
        'title',
        'description',
        'file_path',
        'file_name',
        'file_size',
        'file_type',
        'width',
        'height',
        'sort',
        'is_cover',
        'status',
    ];

    protected $casts = [
        'file_path' => 'array',
        'file_size' => 'integer',
        'width'     => 'integer',
        'height'    => 'integer',
        'sort'      => 'integer',
        'is_cover'  => 'boolean',
        'status'    => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function albumGroup()
    {
        return $this->belongsTo(AlbumGroup::class, 'album_group_id');
    }
}

