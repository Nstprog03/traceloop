<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorSetting extends Model
{
    protected $casts = [
        'config' => 'array'
    ];

    protected $fillable = [
        'sensor_slug',
        'config'
    ];
    
    public function getConfigAttribute($value)
    {
        return json_decode($value, true);
    }
}