<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapaFormsSubmitted extends Model
{
    use HasFactory;

    protected $table = 'capa_forms_submitted';

    protected $fillable = ['deviations_second_id', 'is_submitted', 'visit_id'];
}
