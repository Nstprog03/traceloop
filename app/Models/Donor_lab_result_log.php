<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor_lab_result_log extends Model
{
    use HasFactory;

    protected $table = 'donor_lab_result_log';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visitId',
        'manifests_id',
        'issue_id',
        'deferral_id',
        'schedule_activities_id',
        'manifest_results_sftp_id',
    ];

    /**
     * @return BelongsTo
    */
    

}
