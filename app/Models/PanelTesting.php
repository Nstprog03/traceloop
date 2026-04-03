<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanelTesting extends Model
{
    use HasFactory;

    protected $table = 'panel_testing';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'panel_name',
    ];

    /**
     * @return BelongsTo
    */
    

}
