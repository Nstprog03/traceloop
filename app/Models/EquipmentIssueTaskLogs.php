<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipmentIssueTaskLogs extends Model {
    use HasFactory;
    protected $table = 'equipment_issue_task_logs';
    public $timestamps = false;

    protected $fillable = [
        'equipment_id',
        'collection_issue_id',
        'created_at',
    ];
}