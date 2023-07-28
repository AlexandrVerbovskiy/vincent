<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    ##admins MANAGEMENT
    const ROLE_DIRECTOR = 1;
    const ROLE_ACCOUNT_MANAGER = 2;
    const ROLE_FINANCIAL_CONTROLLER_FOREX_MANAGER = 3;
    const ROLE_GENERAL_MANAGER = 4;

    ##PURCHASE & SALE
    const ROLE_SALES_REP = 5;
    const ROLE_PURCHASE_REP = 6;

    ##DOCUMENTATION
    const ROLE_DOCUMENT_MANAGER = 7;
    const ROLE_OPERATION_TEAM = 8;

    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role_id',
        'google_id',
        'facebook_id',
        'token_approve',
        'token_email',
        'email_verified_at',
        'approved'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::with('role');

        if ($options['searchValue']) {
            foreach ($options['searchValue'] as $key => $value) {
                if ($key === 'role'){
                    $query->orWhereHas('role', function ($query) use ($value) {
                        $query->where('title', 'like', '%' . $value . '%');
                    });
                }else{
                    $query->orWhere($key, 'like', '%' . $value . '%');
                }
            }
        }

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function isAdmin()
    {
        return
            $this->role_id == self::ROLE_DIRECTOR ||
            $this->role_id == self::ROLE_ACCOUNT_MANAGER ||
            $this->role_id == self::ROLE_FINANCIAL_CONTROLLER_FOREX_MANAGER ||
            $this->role_id == self::ROLE_GENERAL_MANAGER;
    }
}
