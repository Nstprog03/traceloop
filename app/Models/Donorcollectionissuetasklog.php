<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donorcollectionissuetasklog extends Model
{
    use HasFactory;

    protected $table = 'donor_collection_issue_task_log';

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
        'collection_issue_id',
        'test_type',
        'status',
        'task_id',
        'equipment_issue_task_mapping_logs_id',
        'form_submission_id'
    ];

    public function issueCollectionException()
    {
        return $this->belongsTo(IssueCollectionException::class, 'collection_issue_id');
    }

    // Define the relationship to Task
    public function task()
    {
        return $this->belongsTo(Tasks::class);
    }

    // Define the relationship to Donor
    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

}
