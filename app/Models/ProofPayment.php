<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProofPayment extends Model
{
    use HasFactory;
    protected $table = 'proof_payments';
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo('App\Models\Order', 'order_id');
    }
    public function customer()
    {
        return $this->belongsTo('App\Models\Customer', 'customer_id');
    }
}
