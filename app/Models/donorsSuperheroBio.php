<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class donorsSuperheroBio extends Model
{
    use HasFactory;

    protected $table = 'donors_superherobio';

    protected $fillable = ['booking_date', 'booking_time', 'phone_number', 'email', 'image', 'notification_sent', 'device_id'];
}
