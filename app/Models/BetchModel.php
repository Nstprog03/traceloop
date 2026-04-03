<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BetchModel extends Model
{
    use HasFactory;

    protected $table = 'betches';

    protected $fillable = ['name', 'type', 'ucn','betch_id','stage'];
    public function stageLogs()
    {
        return $this->hasMany(\App\Models\StageLog::class, 'batch_id');
    }
    public function bottles()
    {
        return $this->hasMany(\App\Models\InventoryForBottle::class, 'betch_id', 'betch_id');
    }
}
