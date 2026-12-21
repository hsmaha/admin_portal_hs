<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DirectCommissionStoreRequest extends FormRequest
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
            'bank_id' => ['required_if:transaction_mode,bank'],
            'tuition_fees_currency' => ['required'],
            'commission' => ['required'],
            'commission_tax_percent' => ['required'],
            'commission_after_tax' => ['nullable'],
            'commission_in_rupees' => ['nullable'],
            'commission_rupees_tax' => ['required'],
            'commission_in_rupees_after_tax' => ['required'],
            'payer_type' => ['required'],
            'payer_details' => ['nullable'],
            'transaction_mode' => ['nullable'],
            'commission_mode' => ['nullable'],
        ];
    }
}
