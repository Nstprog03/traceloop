<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deviation extends Model
{
    use HasFactory;

    protected $table = 'deviation';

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
}
