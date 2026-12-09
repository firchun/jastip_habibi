<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'customer_id',
        'subdivision_id_from',
        'subdivision_id',
        'user_id',
        'no_resi',
        'price',

        'weight_item',
        'weight_volume_length',
        'weight_volume_breadth',
        'weight_volume_height',
        'weight_volume',
        'weight',
        'postal_fee',

        'cod_fee',
        'packing_fee',
        'pick_up_fee',
        'other_fee',

        'total_fee',
        'promo_id',
        'discount_amount',
        'discount_percent',
        // 'unit',

        'date',
        'transportation_type',
        'description',
        'is_send_bill',
        'info'
    ];
    
    // protected $guarded = [];

    /**
     * 
     */
    public function subdivision()
    {
        return $this->belongsTo('App\Models\Subdivision');
    }

    public function customer()
    {
        return $this->belongsTo('App\Models\Customer');
    }

    public function statuses()
    {
        return $this->belongsToMany('App\Models\Status');
    }
    
    public function order_status()
    {
        return $this->hasMany('App\Models\Orderstatus');
    }

    public function orderCartons()
    {
        return $this->belongsToMany('App\Models\Carton')->withPivot('id'); // ->withPivot('date_estimation');
    }

    public function orderFees()
    {
        return $this->belongsToMany('App\Models\Fee')->withPivot('fee');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function fotos()
    {
        return $this->belongsToMany('App\Models\OrderFoto');
    }
   public function orderFotos()
    {
        return $this->hasMany(OrderFoto::class, 'order_id', 'id');
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class, 'promo_id');
    }

}
