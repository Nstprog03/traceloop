<?php
// ----------------------------------------------------------------------------
// app/Models/DoseOverride.php
// ----------------------------------------------------------------------------
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class DoseOverride extends Model
{
    protected $fillable = ['dosing_order_id','user_id','reason','conflict_snapshot'];
    protected $casts    = ['conflict_snapshot'=>'array'];
    public function order() { return $this->belongsTo(DosingOrder::class,'dosing_order_id'); }
    public function user()  { return $this->belongsTo(User::class); }
}
