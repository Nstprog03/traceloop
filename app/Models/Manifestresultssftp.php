<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manifestresultssftp extends Model
{
    use HasFactory;

    protected $table = 'manifest_results_sftp';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'file_name',
        'file_id',
        'manifest_id',
        'blank_one',
        'test_type',
        'test_result',
        'test_status',
        'test_perform_date',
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
