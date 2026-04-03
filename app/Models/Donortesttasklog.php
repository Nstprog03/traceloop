<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donortesttasklog extends Model
{
    use HasFactory;

    protected $table = 'donor_test_task_log';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visit_id',
        'donor_id',
        'manifest_id',
        'issue_id',
        'task_id',
        'test_type',
        'status',
    ];

    /**
     * @return BelongsTo
    */
    

}
