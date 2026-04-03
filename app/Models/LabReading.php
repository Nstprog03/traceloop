<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'name', 'value', 'unit',
        'reference_range', 'measured_at', 'source','pct_of_ref','is_aging','is_recommendation'
    ];

    protected $casts = [
        'measured_at' => 'immutable_datetime',
        'value'       => 'float',
    ];
}
