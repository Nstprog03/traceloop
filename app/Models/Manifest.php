<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manifest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'total_donors_count',
        'manifest_number',
        'destination',
        'target_shipped_date',
        'bill_of_lading',
        'status',
    ];

    /**
     * @return mixed
     */
    public function manifest_details()
    {
        return $this->hasMany(ManifestDetails::class, 'manifest_id');
    }

}
