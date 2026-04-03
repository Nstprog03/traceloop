<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoringUnits extends Model {
    use HasFactory;
    protected $table = 'coring_units';

    protected $fillable = [
        'scanCode',
        'sampleType',
        'isActive',
        'created_at',
        'updated_at',
    ];
}