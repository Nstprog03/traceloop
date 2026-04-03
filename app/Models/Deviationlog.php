<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deviationlog extends Model
{
    use HasFactory;

    protected $table = 'deviation_log';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'collection_exception_event_id',
        'visitor_collection_issue_task_id',
        'note',
        'created_by',
    ];

    /**
     * @return BelongsTo
    */
    

}
