<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipmentRequest extends FormRequest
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
            'name' => 'required|unique:equipments,name,'.$this->route('equipment')->id,
            'type' => 'required',
            'series_number' => 'required|max:255',
            'model_number' => 'required|max:255',
            'certification_date' => 'required',
            'equipment_reason' => 'required',
        ];

        // return [
        //     'name' => 'required|unique:equipments,name,'.$this->route('equipment')->id,
        //     'type' => 'required',
        //     'certification_date' => 'required',
        //     'expiration' => 'required',
        //     'assign_to' => 'required',
        //     'equipment_reason' => 'required',
        // ];
    }
}
