<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberUserLevelRight extends Model
{
    protected $table = 'member_user_level_rights';

    protected $fillable = [
        'store_id',
        'level_id',
        'level_num',
        'title',
        'content',
        'pic_url',
        'rights_key',
        'rights_value',
    ];

    protected $casts = [
        'level_num' => 'integer',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function level()
    {
        return $this->belongsTo(MemberUserLevel::class, 'level_id');
    }
}

