<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferAssetRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'hs_employee_id' => ['required', 'exists:hs_employees,emp_id'],
            'assigned_date' => ['required', 'date'],
            'expected_return_date' => ['nullable', 'date', 'after_or_equal:assigned_date'],
            'accessories_issued' => ['nullable', 'array'],
            'remarks' => ['nullable', 'string'],
            'returned_condition' => ['nullable', 'in:new,good,fair,damaged'],
            'accessories_returned' => ['nullable', 'array'],
            'missing_accessories' => ['nullable', 'string'],
        ];
    }
}
