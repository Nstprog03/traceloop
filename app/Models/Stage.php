<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    use HasFactory;

    protected $fillable = [
        'stage_name',
        'date',
        'stage_slug',
        'stage_title',
        'date',
        'duration_hours',
        'duration_minutes',
    ];

    public function items()
    {
        return $this->hasMany(StageItem::class);
    }
}
