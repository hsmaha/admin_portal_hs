<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TargetStoreRequest extends FormRequest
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
            'start_month' => ['required'],
            'end_month' => ['required'],
            'title' => ['required','max:200'],
            'province_id' => ['required'],
            'user_target' => ['required'],
            'status' => ['required'],
            'dashboard_active' => ['required'],
            'year' => ['required'],
        ];
    }
}
