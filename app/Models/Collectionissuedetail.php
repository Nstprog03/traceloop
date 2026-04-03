<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collectionissuedetail extends Model
{
    use HasFactory;

    protected $table = 'collection_issue_detail';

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
    ];

    /**
     * @return BelongsTo
    */
    

}
