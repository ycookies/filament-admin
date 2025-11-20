<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpType extends Model
{
    protected $table = 'help_types';

    protected $fillable = [
        'store_id',
        'parent_id',
        'name',
        'description',
        'sort_order',
        'depth',
    ];

    protected $casts = [
        'parent_id'  => 'integer',
        'sort_order' => 'integer',
        'depth'      => 'integer',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function parent()
    {
        return $this->belongsTo(HelpType::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(HelpType::class, 'parent_id');
    }

    public function helps()
    {
        return $this->hasMany(Help::class, 'type_id');
    }
}

