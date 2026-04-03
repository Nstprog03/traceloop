<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssuecollectionException extends Model
{
    use HasFactory;

    protected $table = 'issue_collection_exception';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'issue_collection_exception_name',
        'issue_collection_exception_type',
        'collection_event_id',
        'super_soft_collection_exception_id',
        'issueCollectionException',
        'task_id',
        'role_id_for_task',
        'task_id_1',
        'task_id_2',
        'task_id_3',
        'task_id_4',
        'task_id_5',
        'task_id_6',
        'role_id_for_task_1',
        'role_id_for_task_2',
        'role_id_for_task_3',
        'role_id_for_task_4',
        'role_id_for_task_5',
        'role_id_for_task_6',
        'first_deviation',
        'second_deviation',
    ];

    /**
     * @return BelongsTo
    */
    

}
