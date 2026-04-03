<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Forms extends Model
{
    use HasFactory;

    protected $table = 'forms';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'form_id',
        'form_name',
        'type',
        'qr_code',
        'form_data',
        'form_settings',
        'status',
        'accessBy',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'form_settings' => 'array',
    ];

    public function getQrCodeAttribute($value)
    {
        return $value ? asset('uploads/'.$value) : NULL;
    }

    /**
     * @return mixed
     */
    public function scheduleActivities()
    {
        return $this->hasMany(ScheduleActivities::class, 'form_id');
    }

    /**
     * @return mixed
     */
    public function associateForms()
    {
        return $this->hasMany(AssociateForms::class, 'form_id');
    }

}
