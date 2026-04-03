<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorResultParameter extends Model
{
    use HasFactory;

    protected $table = 'donor_result_parameters';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'test_type',
        'min_valu',
        'max_value',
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
