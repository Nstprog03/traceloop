<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingDetail extends Model
{
    use HasFactory;

    protected $table = 'training_detail';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'form_id',
        'training_id',
        'user_id',
        'traning_status',
        'form_submission_id',
        'qa_management_review',
        'qa_review',
    ];

    /**
     * @return BelongsTo
    */
    

}
