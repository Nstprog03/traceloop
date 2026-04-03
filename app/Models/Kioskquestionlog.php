<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kioskquestionlog extends Model
{
    use HasFactory;

    protected $table = 'kiosk_question_log';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'main_q_id',
        'sub_q_id_yes',
        'sub_ans_yes',
        'sub_q_id_no',
        'sub_ans_no',
    ];

    /**
     * @return BelongsTo
    */
    

}
