<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalaryInvoiceStoreRequest extends FormRequest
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
            'user_id' => ['required','numeric'],
            'salary_month' => ['required'],
            'date' => ['required','date'],
            'basic_salary' => ['required','numeric'],
            'internet_amount' => ['nullable','numeric'],
            'mobile_amount' => ['nullable','numeric'],
            'leave_encashment_amount' => ['nullable','numeric'],
            'punctuality_bounus' => ['nullable','numeric'],
            'monthly_allowance' => ['nullable','numeric'],
            'late_deduction' => ['nullable','numeric'],
            'registrations_amount' => ['nullable','numeric'],
            'traveling_amount' => ['nullable','numeric'],
            'visa_application_commissions' => ['nullable','numeric'],
            'gross_payable_amount' => ['required'],
            'income_tax' => ['required','numeric'],
            'advance_loan' => ['nullable','numeric'],
            'net_payable' => ['required','numeric'],
            'payment_mode' => ['required'],
        ];
    }
}
