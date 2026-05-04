<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 

class User extends Authenticatable
{
    use HasFactory, Notifiable,HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'subdivision_id',
        'role',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * 
     */
    public function subdivision()
    {
        return $this->belongsTo('App\Models\Subdivision');
    }

    public function orders()
    {
        return $this->belongsToMany('App\Models\Order');
    }

    public function roleName()
    {
        if (\Auth::user()->role == 1) {

            return 'Administrator';
        } elseif (\Auth::user()->role == 2) {

            return 'Operator';
        } elseif (\Auth::user()->role == 3) {

            return 'Admin Cabang';
        } elseif (\Auth::user()->role == 4) {

            return 'Disabled';
        
         } elseif (\Auth::user()->role == 5) {

            return 'Kurir';
        }
    }

    public static function isAdministrator()
    {
        if (\Auth::user()->role == 1)
            return true;
        else
            return false;
    }


    public static function isOperator()
    {
        if (\Auth::user()->role == 2)
            return true;
        else
            return false;
    }

    public static function isAdmin()
    {
        if (\Auth::user()->role == 3)
            return true;
        else
            return false;
    }
    public static function isDisabled()
    {
        if (\Auth::user()->role == 4)
            return true;
        else
            return false;
    }
    public static function isKurir()
    {
        if (\Auth::user()->role == 5)
            return true;
        else
            return false;
    }
}
