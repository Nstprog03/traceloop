<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donorcase extends Model
{
    use HasFactory;

    protected $table = 'donor_case';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'donorID',
        'qualifed_status',
        'waste_type_id',
    ];

    /**
     * @return BelongsTo
    */
    

}
