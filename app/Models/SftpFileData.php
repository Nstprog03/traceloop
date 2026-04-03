<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SftpFileData extends Model
{
    use HasFactory;

    protected $table = 'qualtext_received_files';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'file_name',
        'file_content',
    ];

    /**
     * @return BelongsTo
    */
    

}
