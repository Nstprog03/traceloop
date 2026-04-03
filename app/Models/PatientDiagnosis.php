<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientDiagnosis extends Model
{
    protected $table = 'patient_diagnoses';
    public $timestamps = false; // only recorded_at exists
    protected $fillable = ['patient_id','icd10_code','status','recorded_at'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
