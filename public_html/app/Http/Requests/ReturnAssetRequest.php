<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturnAssetRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'return_date' => ['nullable', 'date'],
            'returned_condition' => ['required', 'in:new,good,fair,damaged'],
            'accessories_returned' => ['nullable', 'array'],
            'missing_accessories' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
