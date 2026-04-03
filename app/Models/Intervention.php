<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Intervention extends Model{
    protected $casts = [
        'timestamp' => 'datetime',
    ];
    protected $fillable = ['timestamp', 'dosage','stage_slug','betch_id'];
    public $timestamps = false;
}