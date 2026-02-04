<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Land extends Model
{
    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'surface_area',
        'price',
        'type',
        'city',
        'region',
        'status',
        'latitude',
        'longitude',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function soilAnalysis()
    {
        return $this->hasOne(SoilAnalysis::class);
    }
}
