<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SsnSearchbugResults extends Model
{
    use HasFactory;

    protected $table = 'ssn_searchbug_results';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ssnFNAME',
        'ssnMNAME',
        'ssnLNAME',
        'ssnDOB',
        'ssnSTATE',
        'ssnYear',
        'mySSNformated',
    ];

    /**
     * @return BelongsTo
    */
    

}
