<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    protected $table = 'website';

    protected $fillable = [
        'seller_id',
        'web_code',
        'website_name',
        'website_domain',
        'website_logo',
        'filing_number',
        'website_icon',
        'wechat_appkey',
        'wechat_secret',
        'kf_tel',
        'kf_work_time',
        'mobile',
        'email',
        'qrcode',
        'web_qrcode',
        'about',
        'is_run',
    ];

    protected $casts = [
        'is_run' => 'boolean',
    ];
}

