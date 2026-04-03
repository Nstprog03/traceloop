<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipmentIssueTaskMappingLogs extends Model {
    use HasFactory;
    protected $table = 'equipment_issue_task_mapping_log';
    public $timestamps = false;

    protected $fillable = [
        'equipment_id',
        'equipment_issue_task_logs_id',
        'tasks_id',
        'forms_id',
        'form_submission_id',
        'created_at',
    ];

    public function task()
    {
        return $this->belongsTo(Tasks::class, 'tasks_id');
    }

    // Define the relationship to Form
    public function form()
    {
        return $this->belongsTo(Forms::class, 'forms_id');
    }

    // Define the relationship to Equipment
    public function equipment()
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }
}