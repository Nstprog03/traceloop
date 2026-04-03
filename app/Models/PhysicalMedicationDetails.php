<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhysicalMedicationDetails extends Model
{
    use HasFactory;

    protected $table = 'physical_medication_details';
    
    protected $fillable = 
    [
        'visitId',
        'medication',
        'dosage',
        'frequency',
        'start_date',
        'end_date',
        'followup_date',
        'deferral_type',
        'comments',
    ];
}
