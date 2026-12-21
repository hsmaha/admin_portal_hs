<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarketingPaymentLogRequest extends FormRequest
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
            'amount' => 'required',
            'total_amount' => 'required',
            'date_range' => 'required',
            'bank_id' => 'required',
            'title' => 'required|max:100',
            'card_holder_name' => 'required|max:100',
            'card_last_digits' => 'required|max:100',
            'description' => 'nullable',
        ];
    }
}
