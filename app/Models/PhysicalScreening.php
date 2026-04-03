<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhysicalScreening extends Model
{
    use HasFactory;

    protected $table = 'physical_screenings';
    
    protected $fillable = 
    [
        'donor_walk',
        'pupils',
        'former_ears_nose_throat',
        'palpate_scalp',
        'palpate_lymph',
        'rashes',
        'heart_sounds',
        'lungs_upper',
        'upper_quadrants',
        'palpate_abdomen',
        'palpate_liver_spleen',
        'inspect_ankles',
        'review_flip_chart',
        'general_appearance',
        'neurological',
        'psychiatric',
        'donor_walk_note',
        'pupils_note',
        'former_ears_nose_throat_note',
        'palpate_scalp_note',
        'palpate_lymph_note',
        'rashes_note',
        'heart_sounds_note',
        'lungs_upper_note',
        'upper_quadrants_note',
        'palpate_abdomen_note',
        'palpate_liver_spleen_note',
        'inspect_ankles_note',
        'review_flip_chart_note',
        'general_appearance_note',
        'inspector_present_note',
        'neurological_note',
        'psychiatric_note',
        'visitId',
        'status',
        'payment_account',
        'package_number',
        'ucn',
        'is_inspector_present',
        'is_donor_suitability',
        'medication_status',
        'approve_by_doctor',
        'approve_by_qa',
        'notes_by_qa',
        'body_art_interview',
        'body_art_interview_note',
        'failans',
        'form_ds_check',
        'inspector_sign'
    ];
}
