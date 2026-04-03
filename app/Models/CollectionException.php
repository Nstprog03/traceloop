<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionException extends Model
{
    use HasFactory;

    protected $table = 'collection_exception';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'collection_exception_name',
        'form_id',
        'role_id_for_form_1',
        'role_id_for_form_2',
        'role_id_for_form_3',
        'role_id_for_form_4',
        'role_id_for_form_5',
        'deferrals',
        'create_issue',
        'role_id_for_issue',
        'collection_event_id',
        'super_soft_collection_exception_id',
        'collectionissue_id',
        'deferralId',
        'additionalType',
        'description',
        'associatedEvent',
    ];

    /**
     * @return BelongsTo
    */
    

}
