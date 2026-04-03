<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formsignature extends Model
{
    use HasFactory;

    protected $table = 'form_signature';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'form_id',
        'created_by',
        'sigImageData',
        'sigRawData',
        'form_signature_id',
        'visit_id'
    ];

    /**
     * @return BelongsTo
    */


}
