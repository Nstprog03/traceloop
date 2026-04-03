<?php
// 8. Sterile Filtration
namespace App\Models\Stages;

class SterileFiltration extends AbstractStage
{
    protected $table = 'sterile_filtration';

    protected $fillable = [
        'batch_id', 'start_time', 'end_time',
        'filtration_duration_min', 'endotoxin_level','filter_integrity', 'notes',
    ];
}
