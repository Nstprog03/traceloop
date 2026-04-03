<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuleDecision extends Model
{
    use HasFactory;
	
	protected $fillable = [
        'timestamp',
        'group',
        'winner',
        'losers',
        'risk',
        'edge',
    ];

    protected $casts = [
        'timestamp' => 'datetime',   // ✅ converts to Carbon automatically
        'losers'    => 'array',      // ✅ handles JSON
        'risk'      => 'array',      // ✅ handles JSON
        'created_at'=> 'datetime',
        'updated_at'=> 'datetime',
    ];
}
