<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScreeningVisitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'visitId',
        'nurse_spe_status',
        'qa_spe_status',
        'visit_datetime',
        'status',
        'current_index',
        'slug',
        'visitor_close_date_time',
        'donation_status',
        'donation_datetime',
        'return_visitor',
        'visitor_active_status'
    ];

    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    public function queueStatus()
    {
        return $this->belongsTo(QueueStatus::class, 'visitId', 'visitId');
    }

    public function phlebotomy(){
        return $this->hasOne(PhlebotomyScreening::class, 'visitId', 'visitId');
    }

    public function medical(){
        return $this->hasOne(MedicalScreening::class, 'visitId', 'visitId');
    }

    public function physical(){
        return $this->hasOne(PhysicalScreening::class, 'visitId', 'visitId');
    }

    public function payment()
    {
        return $this->hasOne(Donorpaymentstag::class, 'visitId', 'visitId'); // Adjust the foreign key and local key as needed
    }

    public function samplesget(){
        return $this->hasMany(DonorSampleMaster::class, 'visitId', 'visitId');
    }
}