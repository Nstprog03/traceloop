<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shipmentCaseUcnCheck extends Model
{
    use HasFactory;

    protected $table = 'shipment_case_ucn_check';

    protected $fillable = ['case_id', 'ucn', 'checked_by'];
}
