<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carton extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'transportation_id',
        'subdivision_id_from',
        'subdivision_id',
        'name',
        'type',
        'date',
        'weight',
        'description',
        'date_estimation',
        'date_delivery',
        'date_reached',
        'date_ready',
        'foto'
    ];

    public function transportation()
    {
        return $this->belongsTo('App\Models\Transportation');
    }

    public function orderCartons()
    {
        return $this->belongsToMany('App\Models\Order')->withPivot('id');
    }

    public function subdivision()
    {
        return $this->belongsTo('App\Models\Subdivision');
    }

    public function subdivisi()
    {
        
        return $this->belongsTo('App\Models\Subdivisions','subdivision_id_from','id');
    }
}
