<?php

namespace App\Models;

use Database\Factories\RoleFactory;
use Eloquent as Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Spatie\Permission\Models\Role as roleModal;

class Role extends roleModal
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'name',
        'display_name',
        'is_default',
        'guard_name',
    ];

    public static $rules = [
        'display_name' => 'required|unique:roles,display_name',
        'permission_id' => 'required',
    ];
}
