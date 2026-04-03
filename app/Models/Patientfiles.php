<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patientfiles extends Model
{
    use HasFactory;

    protected $table = 'patient_file';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'file',
    ];

    /**
     * @return BelongsTo
    */
    

}
