<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SotuvUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'products' => 'nullable|array|min:1',
            'products.*.product_id' => 'required_with:products|exists:tovarlar,id',
            'products.*.quantity' => 'required_with:products|integer|min:1',
            'products.*.unit_price' => 'required_with:products|numeric|min:0',
        ];
    }
}      
