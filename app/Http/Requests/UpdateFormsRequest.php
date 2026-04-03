<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFormsRequest extends FormRequest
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
            'form_id' => 'required|unique:forms,form_id,'.$this->id,
            'form_name' => 'required|unique:forms,form_name,'.$this->id,
            'form_data' => 'required',
            'form_settings' => 'required'
        ];
    }
}
