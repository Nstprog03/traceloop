<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Icd10Code extends Model
{
    protected $table = 'icd10_codes';
    public $timestamps = false;

    // Adjust if your columns are different
    protected $fillable = ['code', 'short_description_valid_icd_10_fy2025', 'long_description_valid_icd_10_fy2025', 'nf_excl'];
}
