<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor_result_parameters extends Model
{
    use HasFactory;

    protected $table = 'donor_result_parameters';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'test_type',
        'min_value',
        'max_value',
        'expected_result',
        'relevant_issues',
    ];

    /**
     * @return BelongsTo
    */
    

}
