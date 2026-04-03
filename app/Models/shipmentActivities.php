<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shipmentActivities extends Model
{
    use HasFactory;

    protected $table = 'shipment_activities';

    protected $fillable = ['user_id', 'text', 'shipment_id'];
}
