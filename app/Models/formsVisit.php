<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class formsVisit extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'visit_id'];
}
