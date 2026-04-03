<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapaFormsSubmittedValues extends Model
{
    use HasFactory;

    protected $table = 'capa_form_submitted_values';

    protected $fillable = ['field_id', 'field_value', 'capa_forms_submitted_id'];
}
