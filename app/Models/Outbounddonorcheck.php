<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outbounddonorcheck extends Model
{
    use HasFactory;

    protected $table = 'outbound_donor_check';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'donorName',
        'dob',
        'last5SSN',
        'last2DonationDate1',
        'last2DonationDate2',
    ];

    /**
     * @return BelongsTo
    */
    

}
