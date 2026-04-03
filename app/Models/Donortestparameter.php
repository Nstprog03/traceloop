<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donortestparameter extends Model
{
    use HasFactory;

    protected $table = 'donor_test_parameter';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parameter_name',
        'min_value',
        'max_value',
        'expiry_day_duration',
        'deferral_type',
        'temporary_deferral_duration',
        'scheduled_activity',
        'scheduled_activity_role',
        'issue_type',
        'result_type',
    ];

    /**
     * @return BelongsTo
    */
    

}
