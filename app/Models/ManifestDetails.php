<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Manifest;

class ManifestDetails extends Model
{
    use HasFactory;
    
    protected $table = 'manifest_details';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'manifest_id',
        'visitId',
        'scanned_count',
        'remain_count',
        'donor_name',
        'ucn',
    ];

    /**
     * @return BelongsTo
    */
    public function manifest()
    {
        return $this->belongsTo(Manifest::class, 'manifest_id');
    }
}
