<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'question',
        'status',
        'type',
        'options',
        'note',
        'category_id',
        'sequence',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'options' => 'array',
    ];

    // category
    public function category() {
        return $this->belongsTo(QuestionCategory::class, 'category_id', 'id');
    }

    // fields
    public function fields() {
        return $this->hasMany(QuestionField::class);
    }
}
