<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLocationRequest extends FormRequest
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
                'name' => ['required', 'max:255'],
                'url' => ['required', 'max:255'],
                'phone1' => ['required', 'max:20'],
                'mobile1' => ['max:20'],
                'address' => ['required', 'max:150'],
                'city' => ['required', 'max:30'],
                'postal_code' => ['max:10'],
                'email' => ['max:50'],
                'latitude' => ['required', 'max:30'],
                'longitude' => ['required', 'max:30'],
                'openings' => ['required'],
        ];
    }
}
