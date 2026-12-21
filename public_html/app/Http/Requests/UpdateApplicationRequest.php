<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicationRequest extends FormRequest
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
            'enquiry.email' => ['required'],
            'enquiry.mobile_number' => ['required'],
            'enquiry.last_name' => ['required'],
            'enquiry.first_name' => ['required'],
            'application.enquiry_id' => ['required'],
            'application.university_id' => ['required'],
            'application.country_id' => ['required'],
            'application.date' => ['required'],
            'application.operation_manager_id' => ['required'],
            'application.program' => ['required'],
            'application.intake' => ['required'],
            'application.program_study' => ['required'],
            'application.province_id' => ['required'],
            'application.agent_details' => ['nullable'],
            'application.external_uni_id' => ['nullable'],
            'application.pathways' => ['nullable'],
            'application.piority' => ['nullable'],
            'application.piority' => ['nullable'],
            'enquiry.address' => ['nullable'],
        ];
    }
}
