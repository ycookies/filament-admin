<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberUserLevel extends Model
{
    protected $table = 'member_user_levels';

    protected $fillable = [
        'store_id',
        'level_name',
        'level_desc',
        'level_logo',
        'level_num',
        'min_booking_num',
        'max_booking_num',
        'buy_price',
        'discount',
        'reward_points',
        'equity_desc',
        'is_active',
        'is_show',
    ];

    protected $casts = [
        'level_num'       => 'integer',
        'min_booking_num' => 'integer',
        'max_booking_num' => 'integer',
        'buy_price'       => 'decimal:2',
        'discount'        => 'decimal:2',
        'reward_points'   => 'integer',
        'is_active'       => 'boolean',
        'is_show'         => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function rights()
    {
        return $this->hasMany(MemberUserLevelRight::class, 'level_id');
    }
}

