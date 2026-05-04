<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orderstatus extends Model
{
    use HasFactory;
    protected $table = 'order_status';
    
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
    public function fotos()
    {
        return $this->hasMany(OrderFoto::class, 'order_id', 'order_id')
                    ->where('status_id', 1); // Hanya ambil fotos dengan status_id = 1
    }
    // public function payment()
    // {
    //     return $this->hasOne('App\Models\PaymentMethod');
    // }
}
