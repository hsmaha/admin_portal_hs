<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IncentiveRequest extends FormRequest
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
            'user_id' => 'required|integer',
            'enquiry_id' => 'required_if:type,enquiry,Student Commission,Push Up Bonus|nullable',
            'country_id' => 'required_if:type,enquiry,Student Commission,Push Up Bonus|nullable',
            'purpose' => 'nullable',
            'amount' => 'required|numeric',
            'type' => 'required|string',
        ];
    }
}
