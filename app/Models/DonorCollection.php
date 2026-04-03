<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorCollection extends Model {
    use HasFactory;
    protected $table = 'donor_collections';
    
    protected $fillable = [
        'bowl',
        'harness',
        'plasma_container',
        'saline_lot_number',
        'ac',
        'expired_at',
        'donor_id',
        'visitId',
        'type',
        'fenwal_kit',
        'bottle',
        'metadata',
    ];

    public function donor() {
        return $this->belongsTo(Donor::class, 'donor_id');
    }
}