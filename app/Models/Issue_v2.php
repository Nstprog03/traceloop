<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issue_v2 extends Model
{
    use HasFactory;

    protected $table = 'issue_v2';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visitId',
        'task_id',
        'status',
        'note',
    ];

    /**
     * @return BelongsTo
    */
    

}
