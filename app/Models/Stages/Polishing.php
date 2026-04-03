<?php
// 6. Polishing
namespace App\Models\Stages;

class Polishing extends AbstractStage
{
    protected $table = 'polishing';

    protected $fillable = [
        'batch_id', 'start_time', 'end_time',
        'method','ph','yield_value', 'notes',
    ];
}
