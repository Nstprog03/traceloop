<?php
// 4. Concentration & Diafiltration
namespace App\Models\Stages;

class ConcentrationDiafiltration extends AbstractStage
{
    protected $table = 'concentration_diafiltration';

    protected $fillable = [
        'batch_id', 'start_time', 'end_time',
        'process_duration_min', 'membrane_pressure_bar','final_volume_ml','initial_volume_ml', 'notes',
    ];
}
