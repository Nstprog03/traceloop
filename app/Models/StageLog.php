<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StageLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'betch_id',
        'from_stage',
        'to_stage',
        'changed_at',
    ];

    public $timestamps = true;

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    // Optional: relationship to Batch
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}

