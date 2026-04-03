<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NurseComm extends Model
{
    use HasFactory;

    protected $table = 'nurse_comm_bb';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'createdBy',
        'description',
    ];

    /**
     * @return BelongsTo
    */
    public function equipements()
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    /**
     * @return BelongsTo
    */
    public function forms()
    {
        return $this->belongsTo(Forms::class, 'form_id');
    }

}
