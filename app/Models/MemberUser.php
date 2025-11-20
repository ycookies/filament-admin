<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;  // 添加这行

class MemberUser extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, HasRoles;

    protected $table = 'member_users';

    protected $fillable = [
        'store_id',
        'username',
        'phone',
        'email',
        'password',
        'lastLoginTime',
        'lastLoginIp',
        'phoneVerified',
        'emailVerified',
        'avatar',
        'avatarMedium',
        'avatarBig',
        'gender',
        'realname',
        'signature',
        'vipId',
        'vipExpire',
        'nickname',
        'status',
        'balance',
        'freeze_price',
        'groupId',
        'deleteAtTime',
        'isDeleted',
        'messageCount',
        'registerIp',
        'is_certified',
        'parent_id',
        'temp_parent_id',
        'junior_at',
        'is_active',
        'login_status',
        'jti',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'lastLoginTime' => 'datetime',
        'vipExpire'     => 'datetime',
        'junior_at'     => 'datetime',
        'phoneVerified' => 'boolean',
        'emailVerified' => 'boolean',
        'status'        => 'boolean',
        'isDeleted'     => 'boolean',
        'is_certified'  => 'boolean',
        'is_active'     => 'boolean',
        'balance'       => 'decimal:2',
        'freeze_price'  => 'decimal:2',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function level()
    {
        return $this->belongsTo(MemberUserLevel::class, 'vipId');
    }

    public function oauth()
    {
        return $this->hasMany(MemberOauth::class, 'member_user_id');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
        //return $this->hasRole('super_admin');
    }
}

