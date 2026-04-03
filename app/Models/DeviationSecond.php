<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviationSecond extends Model
{
    use HasFactory;

    protected $table = 'deviations_second';

    protected $fillable = [
        'error_code',
        'deviation_category',
        'deviation_date',
        'created_by',
        'major_deviation',
        'investigation_detail',
        'employee_error',
        'product_discrepancy',
        'equipment_discrepancy',
        'procedural_discrepancy',
        'root_cause',
        'final_product_status',
        'donor_status',
        'equipment_status',
        'capa_requirement',
        'signoff',
        'launch_approval_management',
        'launch_approval_lp_clia',
        'launch_approval_quality',
        'clia_task',
        'collection_event_id',
        'super_soft_collection_event_id',
        'visitId',
        'other_explaination_details',
        'equipment_discrepancy_details',
        'product_discrepancy_details',
        'employee_error_details',
        'procedural_discrepancy_details',
        'other_investigation_detail',
        'capa_prompt_testing',
        'chatgpt_response'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Fetch the last inserted deviation number
            $lastRecord = static::latest('id')->first();

            // Determine the next deviation number
            $lastNumber = $lastRecord ? intval($lastRecord->deviation_number) : 0;
            // Ensure the next number is 4 digits, padded with leading zeros
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

            // Set the next deviation number to the model
            $model->deviation_number = $nextNumber;
        });
    }

    public function getUser(){
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function fetchSubmittedForm(){
        return $this->hasOne(CapaFormsSubmitted::class, 'deviations_second_id', 'id');
    }
}
