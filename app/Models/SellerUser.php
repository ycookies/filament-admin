<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;  // 添加这行

class SellerUser extends Authenticatable
{
    use Notifiable, HasApiTokens;

    protected $table = 'seller_users';
    public $guarded = [];

    protected $hidden = [
        'password', 'phone','parent_id',
    ];
    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function store()
    {
        return $this->hasOne(Store::class, 'id', 'store_id');
    }

}
