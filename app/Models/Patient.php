<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    public function diagnoses()
    {
        return $this->hasMany(PatientDiagnosis::class);
    }

    // Handy name accessor (fallback if full_name is null)
    public function getDisplayNameAttribute(): string
    {
        if (!empty($this->full_name)) return $this->full_name;
        return trim(collect([$this->first_name, $this->middle_name ?: null, $this->last_name])->filter()->implode(' '));
    }
}
