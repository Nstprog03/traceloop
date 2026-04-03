<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shipmentLogs extends Model
{
    use HasFactory;

    protected $table = 'shipment_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'shipment_type',
        'shipment_number',
        'shipment_date',
    ];
}