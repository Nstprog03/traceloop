<?php
// 1. Plasma Thawing & Pre‑Treatment
namespace App\Models\Stages;

class PlasmaThawingPreTreatment extends AbstractStage
{
    protected $table = 'plasma_thawing_pre_treatment';

    protected $fillable = [
        'batch_id', 'start_time', 'end_time',
        'post_thaw_volume_ml', 'thaw_duration_min', 'notes',
    ];
}
