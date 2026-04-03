<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'value',
        'measured_at',
        'pct_of_ref'
    ];

    protected $casts = [
        'measured_at' => 'datetime',
    ];

    public function conflicts()
    {
        return $this->hasMany(\App\Models\Conflicts::class, 'sensor_reading_id');
    }
}
