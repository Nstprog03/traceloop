<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Donor extends Authenticatable
{
    use HasFactory;

    // Define a constant
    const APPLICANT = 'Applicant';
    const QUALIFIED = 'Qualfied';
    const DEFER = 'Defer';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'donorID',
        'salution',
        'first_name',
        'last_name', 
        'middle_name',
        'date_of_birth',
        'email',
        'phone', 
        'address',
        'address1',
        'street_no',
        'street_name',
        'city',
        'country',
        'street', 
        'state', 
        'zip',
        'ssn_passport_number',
        'doucment',
        'doc_type',
        'bio_metric', 
        'fingare_scan', 
        'image', 
        'gender',
        'ethnicity_id',
        'donor_program_id',
        'language_id',
        'note',
        'nddr_status',
        'nddr_data', 
        'created_by',
        'status',
        'donor_status',
        'marketing_campaign',
        'spe_sample',
        'donor_category',
        'donor_category_text',
        'dataimage',
        'acknowledgement_required',
        'kiosk_form_group',
        'deferral_permanent',
        'deferral_temporary',
        'deferralNotes',
        'known_occurance_date',
        'occurrence_date',
        'serum_expiring',
        'last_donation_volume'
    ];

    /**
     * @return string
     */
    public static function generateDonorUniqueId()
    {
        $DonorUniqueId = Str::random(10);
        while (true) {
            $isExist = self::where('donorID',$DonorUniqueId)->exists();
            if ($isExist) {
                self::generateDonorUniqueId();
            }
            break;
        }

        return 'HERO'.$DonorUniqueId;
    }

    /*public function getImageAttribute($value)
    {
        return $value ? asset('uploads/donor-faces/'.$value) : NULL;
    }*/
   
    public function getDoucmentAttribute($value)
    {
        return $value ? asset('uploads/'.$value) : NULL;
    }

    /**
     * @return mixed
     */
    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }
    

    /**
     * @return mixed
     */
    public function ethnicity()
    {
        return $this->belongsTo(Ethnicity::class, 'ethnicity_id');
    }

    /**
     * @return mixed
     */
    // public function allergies()
    // {
    //     // return $this->belongsTo(Allergies::class, 'allergies_id');
    // }
   
    /**
     * @return mixed
     */
    public function donorprogram()
    {
        return $this->belongsTo(DonorProgram::class, 'donor_program_id');
    }
   
    /**
     * @return mixed
     */
    public function screening_visitor()
    {
        return $this->hasOne(ScreeningVisitor::class, 'donor_id');
    }

    /**
     * @return mixed
    */
    public function sample_inventory()
    {
        return $this->hasOne(SampleInventory::class, 'donor_id');
    }

    /**
     * @return mixed
     */
    public function screening_visitors()
    {
        return $this->hasMany(ScreeningVisitor::class, 'donor_id');
    }
    
    /**
     * @return mixed
     */
    public function donor_allergies()
    {
        return $this->hasMany(DonorAllergies::class, 'donor_id');
    }

    /**
     * @return mixed
     */
    public function donor_collection()
    {
        return $this->hasOne(DonorCollection::class, 'donor_id');
    }

    public function getFullNameAttribute()
    {
        return $this->salution . ' ' .$this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name;
    }

    public function fetchSumbitions(){
        return $this->hasMany(Submition::class, 'screening_visitor_id', 'id');
    }
}
