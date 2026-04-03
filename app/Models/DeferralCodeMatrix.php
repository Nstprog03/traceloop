<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DeferralCodeMatrix extends Model {
    use HasFactory;
    protected $table = 'deferral_code_matrix';

    protected $fillable = [
        'deferral_code_name',
        'deferral_type',
        'temporary_deferral_days',
        'lookback_period_in_days',
        'sex_partner',
        'cohabitants',
        'hazardous',
        'is_active',
        'created_at',
        'updated_at',
    ];
}