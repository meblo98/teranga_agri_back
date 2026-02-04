<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoilAnalysis extends Model
{
    protected $fillable = [
        'land_id',
        'ph',
        'organic_matter',
        'nitrogen',
        'phosphorus',
        'potassium',
        'moisture',
        'recommendations',
    ];

    public function land()
    {
        return $this->belongsTo(Land::class);
    }
}
