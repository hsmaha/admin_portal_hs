<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
                'name' => ['required', 'max:40'],
                'sur_name' => ['required', 'max:50'],
                'father_name' => ['required', 'max:50'],
                'address' => ['required', 'max:160'],
                'city' => ['required', 'max:50'],
                'nic_number' => ['required', 'max:20'],
                'email' => ['required', 'unique:users', 'max:60', 'email'],
                'personal_mobile' => ['max:30'],
                'designation' => ['required', 'max:100'],
                'ending_date' => ['nullable', 'date'],
                'joining_date' => ['nullable', 'date'],
                'dob' => ['nullable', 'date'],
                'education' => ['max:255'],
                'abroad_experience' => ['max:255'],
                'hs_consultants_experience' => ['max:255'],
                'counseling_experience' => ['max:255'],
                'years_of_experience' => ['max:10'],
                'successful_visa' => ['max:10'],
                'granted_scholarship' => ['max:30'],
                'password' => ['nullable', 'string', 'min:6'],
                'province_id' => ['required'],
        ];
    }
}
