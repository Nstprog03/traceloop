<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    public $fillable = [
        'title',
        'type',
        'description',
        'read_at',
        'user_id',
    ];

    protected $casts = [
        'title' => 'string',
        'type' => 'string',
        'description' => 'string',
        'read_at' => 'timestamp',
        'user_id' => 'integer',
    ];
    const BOOKED = 'booked';

    const CHECKOUT = 'checkout';

    const CANCELED = 'canceled';

    const PAYMENT_DONE = 'payment_done';

    const REVIEW = 'review';

    const LIVE_CONSULTATION = 'live_consultation';

    const APPOINTMENT_CREATE_DOCTOR_MSG = 'booked appointment with you at';

    const APPOINTMENT_CREATE_PATIENT_MSG = 'Your Appointment has been booked between';

    const APPOINTMENT_CANCEL_PATIENT_MSG = 'Your Appointment has been cancelled by';

    const APPOINTMENT_CANCEL_DOCTOR_MSG = 'cancelled appointment with you at';

    const APPOINTMENT_PAYMENT_DONE_PATIENT_MSG = 'Your appointment payment has been successful';

    const APPOINTMENT_CHECKOUT_PATIENT_MSG = 'Your Appointment has been checkout by';
}
