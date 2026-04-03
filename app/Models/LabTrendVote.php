<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LabTrendVote extends Model
{
    use HasFactory;

    protected $table = 'lab_trend_votes';

    // Your table has created_at but no updated_at
    public $timestamps = false;

    protected $fillable = [
        'patient_id',
        'lab_name',
        'direction',
        'user_id',
        'created_at',
        'expires_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
}
