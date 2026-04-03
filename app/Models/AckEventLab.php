<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

class AckEventLab extends Model
{
    use HasFactory;

    protected $table = 'ack_events_lab';

    public $timestamps = false;

    protected $fillable = [
        'patient_id',
        'loop_id',
        'policy_tag',
        'event',
        'user_id',
        'order_key',
        'occurred_at',
        'source',
    ];
}
