<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deviationdetail extends Model
{
    use HasFactory;

    protected $table = 'deviation_detail';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'collection_exception_event_id',
        'immediateActionTaken',
        'resolutionValidation',
        'comments',
        'qaReview',
        'status',
        'productImpacted',
        'equipmentImpacted',
        'productSuitability',
        'productSafety',
        'supersoftRecords',
        'ucn',
        'aliasId',
        'physcSub',
        'finalReview',
    ];

    /**
     * @return BelongsTo
    */
}