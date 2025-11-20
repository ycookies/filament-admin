<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $table = 'stores';

    protected $fillable = [
        'store_code',
        'store_name',
        'opening_date',
        'status',
        'device_service_url',
        'platform_service_url',
        'device_sn',
        'region_province_id',
        'province_id',
        'city_id',
        'district_id',
        'address',
        'longitude',
        'latitude',
        'open_time',
        'close_time',
        'is_24_hours',
        'special_note',
        'service_phone',
        'email',
        'wechat_official_account',
        'mini_program_url',
        'wss_address',
    ];

    protected $casts = [
        'opening_date' => 'date',
        'open_time'    => 'datetime',
        'close_time'   => 'datetime',
        'is_24_hours'  => 'boolean',
        'longitude'    => 'decimal:6',
        'latitude'     => 'decimal:6',
    ];
}

