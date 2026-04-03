<?php
// 5. Ion‑Exchange Purification
namespace App\Models\Stages;

class IonExchangePurification extends AbstractStage
{
    protected $table = 'ion_exchange_purification';

    protected $fillable = [
        'batch_id', 'start_time', 'end_time',
        'yield_value', 'gradient_conditions', 'notes',
    ];
}
