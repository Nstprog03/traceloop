<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_id',
        'user_id',
        'email',
        'training_id',
        'visit_id',
        'donor_id',
        'issue_id',
        'task_id',
        'schedule_activity_id',
        'equipment_id'
    ];

    public function form()
    {
        return $this->belongsTo(Forms::class, 'form_id', 'id');
    }

    public function submissionData()
    {
        return $this->hasMany(FormSubmissionData::class, 'form_submissions_id', 'id');
    }
}
