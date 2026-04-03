<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class packedCase extends Model
{
    use HasFactory;

    protected $fillable = ['case_id', 'ucn_json', 'is_packed', 'is_qualified'];
}
