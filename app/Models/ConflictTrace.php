<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class ConflictTrace extends Model
{
    protected $fillable = ['conflict_id','trace'];
    protected $casts    = ['trace'=>'array'];
    public function conflict() { return $this->belongsTo(Conflict::class); }
}