<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoosingUnits extends Model {
    use HasFactory;
    protected $table = 'loosing_units';

    protected $fillable = [
        'scanCode',
        'sampleType',
        'isActive',
        'created_at',
        'updated_at',
    ];
}