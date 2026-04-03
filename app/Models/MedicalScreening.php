<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalScreening extends Model
{
    use HasFactory;

    protected $table = 'medical_screenings';
    
    protected $fillable = [
        'station',
        'CDCS_result',
        'CDCS_data',
        'donor_note',
        'identification',
        'impairment_acknowledgement',
        'appearance_check',
        'arm_check',
        'weight',
        'finger_stick_time',
        'hematocrit',
        'total_protein',
        'blood_pressure',
        'pulse',
        'temp',
        'visitId',
        'blood_diastolic',
        'status',
        'ucn',
        'ucn_barcode',
        'metadata',
        'user_id'
    ];

    public function screening(){
        return $this->hasOne(ScreeningVisitor::class, 'visitId', 'visitId');
    }
}
