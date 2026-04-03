<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngestSetting extends Model
{
    protected $fillable = [
        'host', 'port', 'site', 'firmware', 'stream_mode', 'mock_frames',
    ];

    protected $casts = [
        'port'       => 'integer',
        'stream_mode'=> 'boolean',
        'mock_frames'=> 'array',
    ];
}
