<?php
// 7. Formulation
namespace App\Models\Stages;

class Formulation extends AbstractStage
{
    protected $table = 'formulation';

    protected $fillable = [
        'batch_id', 'start_time', 'end_time',
        'stabilizers', 'final_concentration','formulation_details', 'notes',
    ];
}
