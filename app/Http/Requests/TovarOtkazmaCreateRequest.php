<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TovarOtkazmaCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'branch_id' => 'required|exists:filiallar,id',
            'product_id' => 'required|exists:tovarlar,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required' => 'Filial tanlanishi shart',
            'branch_id.exists' => 'Bunday filial mavjud emas',

            'product_id.required' => 'Mahsulot tanlanishi shart',
            'product_id.exists' => 'Bunday mahsulot mavjud emas',

            'quantity.required' => 'Miqdor kiritilishi shart',
            'quantity.integer' => 'Miqdor butun son bolishi kerak',
            'quantity.min' => 'Miqdor 1 dan kam bolishi mumkin emas',

            'unit_price.required' => 'Bir dona narx kiritilishi shart',
            'unit_price.numeric' => 'Bir dona narx raqam bolishi kerak',
            'unit_price.min' => 'Bir dona narx 0 dan kam bololmaydi',
        ];
    }
}
