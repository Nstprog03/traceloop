<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deferrals extends Model {
    use HasFactory;
    protected $table = 'deferrals';

    protected $fillable = [
        'ucn_id',
        'donor_id',
        'issue_id',
        'note_id',
        'deferral_start',
        'deferral_end',
        'deferral_days',
        'status',
    ];
}