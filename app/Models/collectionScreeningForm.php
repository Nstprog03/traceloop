<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class collectionScreeningForm extends Model
{
    use HasFactory;

    protected $fillable = ['visit_id', 'collection_event_id', 'super_soft_collection_execption_id', 'note'];
}
