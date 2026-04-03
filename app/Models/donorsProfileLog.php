<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class donorsProfileLog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'visit_id', 'action_type', 'action_description', 'donor_id'];

    public function user(){
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}
