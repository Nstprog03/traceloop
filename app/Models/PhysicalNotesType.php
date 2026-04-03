<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhysicalNotesType extends Model
{
    use HasFactory;

    protected $table = 'physical_notes_type';
    
    protected $guarded = ['*'];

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
        'name' => 'required|unique:physical_notes_type,name',
    ];

    /**
     * @return mixed
     */
    public function physicalNotes()
    {
        return $this->hasMany(PhysicalNotes::class, 'note_type');
    }
}
