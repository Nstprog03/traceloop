<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Allergies extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'allergies';
    
    protected $fillable = [
        'name',
        'status',
        'created_by'
    ];

    /**
     * @return mixed
     */
    public function allergies_name()
    {
        return $this->hasMany(DonorAllergies::class, 'allergy_id');
    }
     
}
