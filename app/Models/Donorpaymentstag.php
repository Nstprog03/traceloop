<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donorpaymentstag extends Model
{
    use HasFactory;

    protected $table = 'donor_payment_stag';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visitId',
        'amount',
        'note',
        'payment_date',
    ];

    /**
     * @return BelongsTo
    */
    

}
