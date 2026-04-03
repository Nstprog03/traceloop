<?php
// 9. Fill‑Finish & Packaging
namespace App\Models\Stages;

class FillFinishPackaging extends AbstractStage
{
    protected $table = 'fill_finish_packaging';

    protected $fillable = [
        'batch_id', 'start_time', 'end_time',
        'vial_count', 'fill_volume_ml', 'packaging_status', 'notes',
    ];
}
