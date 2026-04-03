<?php

// app/Models/CaseLog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseLog extends Model
{
    protected $fillable = ['case_id', 'case_name', 'status', 'log_date'];
    public function receptionLog()
    {
        return $this->hasOne(\App\Models\ReceptionLog::class, 'inventory_bottle_id', 'case_id');
    }
}