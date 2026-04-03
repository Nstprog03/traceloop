<?php
// 2. Chromatographic Fractionation
namespace App\Models\Stages;

class ChromatographicFractionation extends AbstractStage
{
    protected $table = 'chromatographic_fractionation';

    protected $fillable = [
        'batch_id', 'start_time', 'end_time',
        'uv_reading', 'yield_value','ph', 'notes',
    ];
}
