<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class equipmentIssueV2 extends Model
{
    use HasFactory;

    protected $table = 'equipment_issue_v2';

    protected $fillable = ['equipment_id', 'notes', 'date', 'activity_id'];
}
