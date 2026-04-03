<?php

namespace App\Http\Requests;

use App\Models\Manifest;
use Illuminate\Foundation\Http\FormRequest;

class CreateManifestRequest extends FormRequest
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
            'manifest_number'=>'required',
            'destination'=>'required',
            'target_shipped_date'=>'required',
            'bill_of_lading'=>'required',
        ];
    }

    /**
     * @return string[]
     */
    public function messages()
    {
        return [
            'manifest_number.required' => 'The Manifest number field is required.',
            'destination.required' => 'The Destination field is required.',
            'target_shipped_date.required' => 'The target shipped date field is required.',
            'bill_of_lading.required' => 'The bill of lading field is required.',
        ];
    }
}
