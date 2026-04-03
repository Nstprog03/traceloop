<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class staffMoods extends Model
{
    use HasFactory;

    protected $table = 'staff_moods';

    protected $fillable = ['users_id', 'mood_type'];
    
    public function getUser(){
        return $this->hasOne(User::class, 'id', 'users_id');
    }
}
