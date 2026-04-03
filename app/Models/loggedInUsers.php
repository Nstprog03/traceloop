<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class loggedInUsers extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'last_active_time', 'loggedin_time'];

    public function getUser(){
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}
