<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormGroupForm extends Model
{
    use HasFactory;

    protected $table = 'form_group_form';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'form_group_id',
        'form_id',
        'order',
    ];

    /**
     * @return BelongsTo
    */
    

}
