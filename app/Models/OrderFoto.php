<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderFoto extends Model
{
    use HasFactory;
    protected $table = 'order_fotos';

    protected $fillable = [
        'id',
        'order_id',
        'foto'
    ];

    public function order()
    {
        return $this->belongsTo('App\Models\Order');
    }
}
