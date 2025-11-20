<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlbumGroup extends Model
{
    protected $table = 'album_groups';

    protected $fillable = [
        'store_id',
        'name',
        'description',
        'sort',
        'status',
    ];

    protected $casts = [
        'sort'   => 'integer',
        'status' => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function albums()
    {
        return $this->hasMany(Album::class, 'album_group_id');
    }
}

