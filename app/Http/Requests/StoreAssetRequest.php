<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'asset_name'   => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'quantity'     => 'required|integer|min:1',
            'condition_id' => 'required|exists:conditions,id',
            'location_id'  => 'required|exists:locations,id',
            'notes'        => 'nullable|string|max:1000',
        ];
    }
}
