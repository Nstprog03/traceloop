<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EpicObservation extends Model
{
    protected $table = 'epic_observation';
    protected $primaryKey = 'observation_id';
    public $incrementing = false;
    protected $keyType = 'string';

    // Your table doesn't look like it has created_at/updated_at
    public $timestamps = false;

    protected $fillable = [
        'observation_id',
        'patient_reference',
        'encounter_reference',
        'specimen_reference',
        'status',
        'code_text',
        'code_primary_system',
        'code_primary_code',
        'code_primary_display',
        'effective_datetime',
        'issued_datetime',
        'value_type',
        'value_string',
        'value_code',
        'value_system',
        'value_display',
        'value_unit',
        'value_number',
        'category_json',
        'interpretation_json',
        'note_json',
        'has_member_json',
        'based_on_json',
        'reference_range_json',
        'org_id',
        'fhir_id',
        'patient_id',
        'raw_json',
    ];

    protected $casts = [
        'effective_datetime' => 'datetime',
        'issued_datetime' => 'datetime',

        // JSON columns (nullable text)
        'category_json' => 'array',
        'interpretation_json' => 'array',
        'note_json' => 'array',
        'has_member_json' => 'array',
        'based_on_json' => 'array',
        'reference_range_json' => 'array',
        'raw_json' => 'array',
    ];
}
