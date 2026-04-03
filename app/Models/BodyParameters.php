<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BodyParameters extends Model
{
    use HasFactory;

    protected $table = 'body_parameters';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'temperature_min',
        'temperature_max',
        'systolic_min',
        'systolic_max',
        'diastolic_min',
        'diastolic_max',
        'pulse_min',
        'pulse_max',
        'man_hematocrit_min',
        'man_hematocrit_max',
        'woman_hematocrit_max',
        'woman_hematocrit_min',
        'total_protein_min',
        'total_protein_max',
        'weight_min',
        'weight_max',
    ];

    /**
     * @return BelongsTo
    */
    

}
