<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NddrCdcsViolation extends Model
{
    use HasFactory;

    protected $table = 'nddr_cdcs_violation';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ssn',
        'is_NDDR',
        'is_CDCS',
    ];

    /**
     * @return BelongsTo
    */
    

}
