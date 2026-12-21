<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadAssetDocumentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'document_type' => ['required', 'in:purchase_invoice,warranty_card,asset_image,signed_agreement,policy_pdf,other'],
            'file' => ['required', 'file', 'max:10240'],
            'assignment_id' => ['nullable', 'exists:asset_assignments,id'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
