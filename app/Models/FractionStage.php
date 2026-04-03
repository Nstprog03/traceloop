<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FractionStage extends Model
{
    protected $fillable = ['slug', 'device_slot', 'hard_limits', 'mu_band'];
    
    protected $casts = [
        'hard_limits' => 'array',
        'mu_band' => 'array',
    ];
}