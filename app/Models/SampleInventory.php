<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SampleInventory extends Model
{
    use HasFactory;

    //Define const variable
    //Status
    const APPLICANT = '1';
    const QUALIFIED = '2';
    const ON_HOLD = '3';
    const DESTROY = '4';
    const DEFER = '5';

    //Sample_types
    const SPE = '1';
    const ATYA = '2';
    const BOTH = '3';

    protected $fillable = [
        'donor_id',
        'phlebotomy_screenings_id',
        'status',
        'sample_type',
        'collected_volume',
        'actual_volume',
    ];

    protected $guarded = ['*'];

    /**
     * @return BelongsTo
    */
    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    /**
     * @return BelongsTo
    */
    public function phlebotomy_screenings()
    {
        return $this->belongsTo(PhlebotomyScreening::class, 'phlebotomy_screenings_id');
    }
}
