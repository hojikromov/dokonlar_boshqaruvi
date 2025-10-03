<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TovarOtkazmaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'branch_id' => 'sometimes|exists:filiallar,id',
            'product_id' => 'sometimes|exists:tovarlar,id',
            'quantity' => 'sometimes|integer|min:1',
            'unit_price' => 'sometimes|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.exists' => 'Bunday filial mavjud emas',
            'product_id.exists' => 'Bunday mahsulot mavjud emas',

            'quantity.integer' => 'Miqdor butun son bolishi kerak',
            'quantity.min' => 'Miqdor 1 dan kam bolishi mumkin emas',

            'unit_price.numeric' => 'Bir dona narx raqam bolishi kerak',
            'unit_price.min' => 'Bir dona narx 0 dan kam bololmaydi',
        ];
    }
}
