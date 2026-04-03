<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionExceptions extends Model
{
    use HasFactory;

    protected $table = 'collection_exceptions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'collection_event_id',
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'name' => 'required|unique:collection_exceptions,name',
        'collection_event_id' => 'required',
    ];

    /**
     * @return BelongsTo
    */
    public function collectionEvents()
    {
        return $this->belongsTo(CollectionEvents::class, 'collection_event_id');
    }

    /**
     * @return mixed
     */
    public function PhlebotomyScreening()
    {
        return $this->hasMany(PhlebotomyScreening::class, 'collection_exception_id');
    }

    /**
     * @return mixed
     */
    public function associateForms()
    {
        return $this->hasMany(AssociateForms::class, 'collection_exception_id');
    }

}
