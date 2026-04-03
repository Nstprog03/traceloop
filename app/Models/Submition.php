<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submition extends Model
{
    use HasFactory;

    public $fillable = [
        'input',
        'question_id',
        'field_id',
        'screening_visitor_id',
        'form_content',
        'input_nurse',
        'comments',
    ];

    public function screening_visitor() {
        return $this->belongsTo(ScreeningVisitor::class, 'screening_visitor_id', 'id');
    }

    public function field()
    {
        return $this->hasMany(QuestionField::class, 'id', 'field_id');
    }
}
