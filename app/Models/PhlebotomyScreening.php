<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhlebotomyScreening extends Model
{
    use HasFactory;
    protected $table = 'phlebotomy_screenings';

    // Define a constant
    const PENDING = 'Pending';
    const POSITIVE = 'Positive';
    const NEGATIVE = 'Negative';
    const DESTROYED = 'Destroyed';
    const ON_HOLD = 'On Hold';
    
    protected $fillable = 
    [
        'visitId',
        'start_time',
        'end_time',
        'phebotomist_name',
        'phebotomist_number',
        'arm_used',
        'spe_atya',
        'program_volume',
        'collected_volume',
        'actual_volume',
        'confirmation',
        'status',
        'bleedlabel',
        'needle_lot_number',
        'collection_event_id',
        'collection_exception_id',
        'notes',
        'collection_notes',
        'collectionnote',
        'sample_status',
        'new_super_soft_collection_exceptions',
        'submitted_collection_events',
        'collection_exceptions',
        'flagged_for_waste',
        'metadata',
        'disconnect_name',
        'restrict_start_time',
        'restrict_arm_check',
        'atv',
        'spe',
        'vmt',
        'nat',
        'restrict_needle_lot',
        'results_sent_at'
    ];

    /**
     * @return mixed
    */
    public function sample_inventories()
    {
        return $this->hasOne(SampleInventory::class, 'phlebotomy_screenings_id');
    }

    /**
     * @return BelongsTo
    */
    public function collectionEvents()
    {
        return $this->belongsTo(CollectionEvents::class, 'collection_event_id');
    }

    /**
     * @return BelongsTo
    */
    public function collectionExceptions()
    {
        return $this->belongsTo(CollectionExceptions::class, 'collection_exception_id');
    }
}
