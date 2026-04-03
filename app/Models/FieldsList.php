<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldsList extends Model {
    use HasFactory;
    protected $table = 'fields_list';

    protected $fillable = [
        'name',
        'type',
        'deferral_code_matrix_id',
        'status',
    ];

    public function donorNotes(){
        return $this->hasOne(DonorNote::class, 'id', 'type');
    }
}