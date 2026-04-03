<?php
// app/Models/Stages/AbstractStage.php

namespace App\Models\Stages;

use Illuminate\Database\Eloquent\Model;

abstract class AbstractStage extends Model
{
    public $timestamps = true;               // created_at / updated_at

    protected $guarded = [];                 // override in child if needed

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    /* each stage row belongs to exactly one batch */
    public function batch()
    {
        return $this->belongsTo(\App\Models\BetchModel::class, 'batch_id');
    }
}
