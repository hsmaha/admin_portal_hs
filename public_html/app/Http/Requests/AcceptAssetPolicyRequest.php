<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AcceptAssetPolicyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'signed_file' => ['nullable', 'file', 'max:10240'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
