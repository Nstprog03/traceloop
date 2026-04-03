<?php
// app/Models/Scenario.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scenario extends Model
{
    protected $table = 'scenarios';

    protected $fillable = [
        'name',
        'description',
        'parameters',
        'icd10_codes',
    ];

    protected $casts = [
        'parameters'  => 'array',
        'icd10_codes' => 'array',
    ];
}
