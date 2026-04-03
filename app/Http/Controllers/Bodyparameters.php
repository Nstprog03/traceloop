<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bodyparameters extends Model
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
    ];

    /**
     * @return BelongsTo
    */
    

}
