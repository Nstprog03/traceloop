<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DosingSetting extends Model
{
    protected $fillable = [
        'sensor_name',
        'threshold_min',
        'threshold_max',
        'dosing_increment',
        'is_deviating'
    ];
}