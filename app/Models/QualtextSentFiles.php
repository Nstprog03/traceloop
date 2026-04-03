<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QualtextSentFiles extends Model
{
    use HasFactory;

    protected $table = 'qualtext_sent_files';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'upload_file_id',
        'sr_file_number',
    ];

    /**
     * @return BelongsTo
    */
    

}
