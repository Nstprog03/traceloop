<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorAllergies extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'donor_allergies';
    
    protected $fillable = [
        'donor_id',
        'allergy_id',
    ];

     
    public function allergies_name()
    {
        return $this->hasOne(Allergies::class, 'allergy_id');
    }

    public function allergies()
    {
        return $this->belongsToMany(Allergies::class, 'donor_allergies');
    }
     
}
