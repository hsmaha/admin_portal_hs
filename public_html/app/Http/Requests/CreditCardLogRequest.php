<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreditCardLogRequest extends FormRequest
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
            'currency' => 'required',
            'enquiry_id' => 'required_if:is_student_payment,true',
            'date' => 'nullable|date',
            'bank_id' => 'required',
            'payment_for' => 'required_if:is_student_payment,true',
            'full_name' => 'required_if:is_student_payment,false',
            'contact_number' => 'required_if:is_student_payment,false',
            'country_id' => 'required_if:is_student_payment,true',
            'university_id' => 'required_if:is_student_payment,true',
            'is_student_payment' => 'required',
            'payment_received' => 'required',
            'exchange_rate' => 'required',
            'card_holder_name' => 'required',
            'amount_in_pkr' => 'required',
            'billed_rate' => 'nullable',
            'profit' => 'nullable',
            'purpose' => 'nullable',
        ];
    }
}
