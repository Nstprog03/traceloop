<?php

namespace App\Http\Requests;

use App\Models\Ethnicity;
use Illuminate\Foundation\Http\FormRequest;

class UpdateServicesRequest extends FormRequest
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
            // 'salution'=>'required',
            'first_name'=>'required',
            'last_name'=>'required',
            // 'middle_name'=>'required',
            'date_of_birth'=>'required',
            'email'=>'required|unique:donors,email,'.$this->route('email')->id,
            'phone'=>'required|unique:donors,phone,'.$this->route('phone')->id,
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'country'=>'required',
            'zip'=>'required',
            // 'ssn_passport_number'=>'required|unique:donors,ssn_passport_number',
            // 'doucment'=>'required',
            // 'bio_metric'=>'required',
            // 'fingare_scan'=>'required',
            // 'image'=>'required',
            'gender'=>'required',
            'ethnicity_id'=>'required',
            'donor_program_id'=>'required',
            'language_id'=>'required',
        ];
    }

    /**
     * @return string[]
     */
    public function messages()
    {
        return [
          //  'name.required' => 'The name field is required.',
        ];
    }
}
