<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionField extends Model
{
    use HasFactory;

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'input',
        'slug',
        'name',
        'type',
        'warning_for',
        'warning_message',
        'options',
        'isOptional',
        'question_id',
        'form_id',
        'form_group',
        'deferral',
        'deferral_action',
        'correct_answer',
        'ask_if_yes',
        'ask_if_no',
        'questionYes',
        'questionNo',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    // form
    public function form() {
        return $this->belongsTo(Forms::class, 'form_id', 'id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    // survey submitions field 
    public function submition() {
        return $this->hasOne(Submition::class, 'field_id', 'id');
    }
    // public function getsubmission(){
    //     return Submition::where('screening_visitor_id','26')->first();
    // }
}
