<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberOauth extends Model
{
    protected $table = 'member_oauth';

    protected $fillable = [
        'member_user_id',
        'type',
        'open_id',
        'info_nick',
        'info_avatar',
    ];

    public function memberUser()
    {
        return $this->belongsTo(MemberUser::class, 'member_user_id');
    }
}

