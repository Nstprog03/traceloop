<?php
// 3. Viral Inactivation
namespace App\Models\Stages;

class ViralInactivation extends AbstractStage
{
    protected $table = 'viral_inactivation';

    protected $fillable = [
        'batch_id', 'start_time', 'end_time',
        'yield_value', 'duration_min','temperature','ph', 'notes',
    ];
}
