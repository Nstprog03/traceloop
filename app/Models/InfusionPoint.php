<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfusionPoint extends Model
{
    protected $table = 'infusion_points';

    protected $fillable = [
        'ts','pump_serial','channel','mode','drug_code','alarm_code','rate','vtbi','source','raw_envelope',
    ];

    protected $casts = [
        'ts' => 'integer',
        'rate' => 'decimal:3',
        'vtbi' => 'decimal:3',
        'raw_envelope' => 'array',
    ];
}
