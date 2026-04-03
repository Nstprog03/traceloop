<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingMaster extends Model
{
    use HasFactory;

    protected $table = 'training_master';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'form_group_id',
        'created_by',
    ];
    
    public function user(){
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function createdBy(){
        return $this->hasOne(User::class, 'id', 'created_by');
    }
    
    public function formGroup(){
        return $this->hasOne(formGroup::class, 'id', 'form_group_id');
    }
}
