<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitordeviationtask extends Model
{
    use HasFactory;

    protected $table = 'visitor_deviation_task';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visitId',
        'issue_collection_exception_id',
        'task_id',
        'status',
        'note',
        'collection_exception_event_id',
    ];

    /**
     * @return BelongsTo
    */
    

}
