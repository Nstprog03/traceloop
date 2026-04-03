<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorNote extends Model {
    use HasFactory;
    protected $table = 'donor_notes';

    protected $fillable = [
        'description',
        'type',
        'donor_id',
        'deferral_code_matrix_id',
        'acknowledgment'
    ];
}