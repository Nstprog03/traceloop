<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TherapyReading extends Model
{
    protected $fillable = ['therapy', 'rate', 'reason', 'measured_at','normalised'];
    protected $casts = [
    'measured_at' => 'datetime',
];
}
