<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhitelistedIp extends Model
{
    use HasFactory;

    protected $table = 'whitelisted_ips';

    const ACTIVE = 1;
    const DEACTIVE = 0;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ip_address',
        'status',
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'ip_address' => 'required|unique:whitelisted_ip,ip_address',
    ];
}
