<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssesstmenRequest extends FormRequest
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
            'enquiry_id' => ['required'],
            'country_id' => ['required'],
            'budget' => ['required', 'max:50'],
            'bank_statment' => ['required', 'max:50'],
            'ielts_score' => ['nullable', 'max:30'],
            'source_of_income' => ['required', 'max:50'],
        ];
    }
}
