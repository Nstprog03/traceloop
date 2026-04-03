<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceptionLog extends Model
{
    protected $table = 'reception_logs';

    protected $fillable = [
        'inventory_bottle_id',
        'received_temperature',
        'visual_inspection',
        'received_date',
        'ucn'
    ];

    public $timestamps = true;
}
