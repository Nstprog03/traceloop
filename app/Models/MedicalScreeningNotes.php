<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MedicalScreeningNotes extends Model {
    use HasFactory;
    protected $table = 'medical_screening_notes';

    protected $fillable = [
        'donor_id',
        'visit_id',
        'field',
        'note1',
        'note2',
        'created_at',
        'updated_at',
    ];
}