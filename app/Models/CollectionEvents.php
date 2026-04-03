<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionEvents extends Model
{
    use HasFactory;

    protected $table = 'collection_events';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'name' => 'required|unique:collection_events,name',
    ];

    /**
     * @return mixed
     */
    public function collectionExceptions()
    {
        return $this->hasMany(CollectionExceptions::class, 'collection_event_id');
    }

    /**
     * @return mixed
     */
    public function PhlebotomyScreening()
    {
        return $this->hasMany(PhlebotomyScreening::class, 'collection_event_id');
    }

    /**
     * @return mixed
     */
    public function associateForms()
    {
        return $this->hasMany(AssociateForms::class, 'collection_event_id');
    }
}
