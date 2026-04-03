<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhysicalNotes extends Model
{
    use HasFactory;

    protected $table = 'physical_notes';

    protected $guarded = ['*'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
    */
    protected $fillable = [
        'donor_id',
        'note_type',
        'note_description',
        'note_action',
        'visitId',
        'assign_to_doctor',
        'approve_by_doctor',
        'notes_by_doctor',
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'donor_id' => 'required',
        'note_type' => 'required',
        'note_description' => 'required',
        'visitId' => 'required',
        'assign_to_doctor' => 'required',
        'approve_by_doctor' => 'required',
        'notes_by_doctor' => 'required',
    ];

    /**
     * @return BelongsTo
    */
    public function physicalNotesType()
    {
        return $this->belongsTo(PhysicalNotesType::class, 'id');
    }

    /**
     * @return BelongsTo
    */
    public function users()
    {
        return $this->belongsTo(User::class, 'assign_to_doctor');
    }

}


