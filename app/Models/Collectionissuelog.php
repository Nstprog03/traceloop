<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collectionissuelog extends Model
{
    use HasFactory;

    protected $table = 'collection_issue_log';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'collection_exception_event_id',
        'note',
        'created_by',
    ];

    /**
     * @return BelongsTo
    */
    

}
