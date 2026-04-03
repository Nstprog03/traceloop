<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateScheduleActivitiesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'activity_name' => 'required',
            'equipment_id' => 'required',
            'activity_frequency' => 'required',
            // 'what_do_next' => 'required',
            // 'activity_status' => 'required',
            // 'activity_reason' => 'required',
        ];
    }

}
