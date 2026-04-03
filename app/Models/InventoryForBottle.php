<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryForBottle extends Model {
    use HasFactory;
    protected $table = 'inventory_for_bottle';

    public $timestamps = false;

    protected $fillable = [
        'ucn',
        'caseNumber',
        'betchNumber',
        'collectionDate',
        'totalVolumn',
        'unitStatus',
        'hazardous',
        'holds',
        'releaseStatus',
        'shipment',
        'donorId',
        'visitId',
        'releaseStatusUpdateAt',
        'created_at',
        'loose_time_move',
        'created_coring',
        'created_loose_unit',
        'packed_case_id',
        'reason_waste',
        'deviation_id',
        'waste_moved_by',
        'waste_move_time',
        'betch_id'
    ];

    protected $attributes = [
        'releaseStatus' => 'Phlebotomy',
    ];

    protected static function booted()
    {
        static::created(function ($acceptedCart) {
            $acceptedCart->update(['releaseStatus' => 'Phlebotomy']);
        });
        // Similarly you can do for updated/deleted events as well
    }
    public function fetchDonor(){
        return $this->belongsTo(Donor::class, 'donorId');
    }

    public function fetchCollection(){
        return $this->hasMany(DonorSampleMaster::class, 'ucn', 'ucn');
    }

    public function user(){
        return $this->hasOne(User::class, 'id', 'waste_moved_by');
    }
}