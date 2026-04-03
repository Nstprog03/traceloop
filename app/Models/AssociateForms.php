<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AssociateForms extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'associate_forms';

    const ASSOCIATE_FORM = 'associate_form';

    protected $with = ['media'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visitId',
        'collection_event_id',
        'collection_exception_id',
        'form_id',
        'send_to_nurse',
        'send_to_qa',
        'send_to_cmo',
        'suitability_send_to_qa',
        'suitability_send_to_cmo',
        'form_status',
        'notes_by_nurse',
        'notes_by_qa',
        'notes_by_cmo',
        'approve_by_qa',
        'approve_by_cmo',
        'suitability_notes_by_qa',
        'suitability_notes_by_cmo',
        'suitability_approve_by_qa',
        'suitability_approve_by_cmo',
        'sutaibility_form_status',

    ];

    const PENDING = '1';
    const SUBMITTED = '2';

    /**
     * @return BelongsTo
    */
    public function collectionEvents()
    {
        return $this->belongsTo(CollectionEvents::class, 'collection_event_id');
    }

    /**
     * @return BelongsTo
    */
    public function collectionExceptions()
    {
        return $this->belongsTo(CollectionExceptions::class, 'collection_exception_id');
    }

    /**
     * @return BelongsTo
    */
    public function forms()
    {
        return $this->belongsTo(Forms::class, 'form_id');
    }

    /**
     * @return BelongsTo
    */
    public function usersNurse()
    {
        return $this->belongsTo(User::class, 'send_to_nurse');
    }

    /**
     * @return BelongsTo
    */
    public function usersQA()
    {
        return $this->belongsTo(User::class, 'send_to_qa');
    }

    /**
     * @return BelongsTo
    */
    public function usersCMO()
    {
        return $this->belongsTo(User::class, 'send_to_cmo');
    }

    /**
     * @return BelongsTo
    */
    public function suitabilityUsersQA()
    {
        return $this->belongsTo(User::class, 'suitability_send_to_qa');
    }

    /**
     * @return BelongsTo
    */
    public function suitabilityUsersCMO()
    {
        return $this->belongsTo(User::class, 'suitability_send_to_cmo');
    }
}
