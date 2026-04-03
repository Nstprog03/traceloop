<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QueueStatus extends Model
{
    use HasFactory;

    CONST KIOSK_STAGE = 'kiosk';
    CONST MEDICAL_SCREENING_STAGE = 'medical-screening';
    CONST PHYSICAL_STAGE = 'physical';
    CONST PHLEBOTOMY_STAGE = 'phlebotomy';

    CONST PENDING = 'pending';
    const WAITING_FOR = 'waiting for';
    CONST INPROGRESS = 'inprogress';
    CONST COMPLETED = 'completed';

    CONST PAYMENT_STAGE = 'Payment collection';

    CONST PYSICAL_CONSENT = 'consent';

    CONST PENDING_KIOSK_STAGE = 1;
    CONST INPROGRESS_KIOSK_STAGE = 2;
    CONST COMPLETED_KIOSK_STAGE = 3;

    CONST PENDING_MEDICAL_SCREENING_STAGE = 4;
    CONST INPROGRESS_MEDICAL_SCREENING_STAGE = 5;
    CONST COMPLETED_MEDICAL_SCREENING_STAGE = 6;

    CONST PENDING_PHYSICAL_STAGE = 7;
    CONST INPROGRESS_PHYSICAL_STAGE = 8;
    CONST COMPLETED_PHYSICAL_STAGE = 9;

    CONST PENDING_PHLEBOTOMY_STAGE = 10;
    CONST INPROGRESS_PHLEBOTOMY_STAGE = 11;
    CONST COMPLETED_PHLEBOTOMY_STAGE = 12;

    CONST PENDING_PAYMENT_COLLECTION = 13;
    CONST INPROGRESS_PAYMENT_COLLECTION = 14;
    CONST COMPLETED_PAYMENT_COLLECTION = 15;

    CONST FILLING_PHYSICAL_CONSENT_PROGRESS = 16;

    public $fillable = [
        'stage',
        'status',
        'visitId',
        'visit_datetime',
        'donor_id',
    ];

    // Queue
    public function donor() {
        return $this->belongsTo(Donor::class, 'donor_id', 'id');
    }
}
