<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DonorActiveForm extends Model {
  use HasFactory;
  protected $table = 'donor_active_form';

  protected $fillable = [
    'donor_id',
    'form_id',
    'isActive',
    'created_at',
    'updated_at',
  ];
}