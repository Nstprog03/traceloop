<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collectionexceptionevent extends Model
{
    use HasFactory;

    protected $table = 'collection_exception_event';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visitId',
        'collection_event_id',
        'super_soft_collection_exception',
        'forms_id',
        'collectionissue_id',
        'form_submission_id',
        'created_by'
    ];

    public function collectionEvent()
    {
        return $this->belongsTo(Collectionevent::class, 'collection_event_id');
    }
    
    public function collectionExceptions()
    {
        return $this->belongsTo(CollectionException::class, 'super_soft_collection_exception');
    }
    
    public function forms()
    {
        return $this->hasMany(Forms::class, 'id', 'forms_id');
    }
    
    public function issueCollectionExceptions()
    {
        return $this->hasMany(IssuecollectionException::class, 'id', 'collectionissue_id');
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
