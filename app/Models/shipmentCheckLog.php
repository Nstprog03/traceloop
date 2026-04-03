<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shipmentCheckLog extends Model
{
    use HasFactory;

    protected $fillable = ['shipment_id', 'user_id', 'checked_by', 'checked_id'];
}
