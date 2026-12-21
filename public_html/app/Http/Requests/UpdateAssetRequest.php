<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssetRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $assetId = $this->route('asset')->id;

        return [
            'asset_type' => ['required', 'in:laptop,mobile'],
            'brand' => ['required', 'max:100'],
            'model' => ['required', 'max:100'],
            'serial_number' => ['required', 'max:150', 'unique:assets,serial_number,'.$assetId],
            'imei' => ['nullable', 'max:50', 'unique:assets,imei,'.$assetId, 'required_if:asset_type,mobile'],
            'company_asset_tag' => ['nullable', 'max:100'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'vendor' => ['nullable', 'max:150'],
            'warranty_expiry' => ['nullable', 'date'],
            'condition' => ['required', 'in:new,good,fair,damaged'],
            'status' => ['nullable', 'in:available,assigned,under_repair,lost,damaged,retired'],
            'accessories' => ['nullable', 'array'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
