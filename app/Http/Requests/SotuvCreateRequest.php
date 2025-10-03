<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SotuvCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'branch_id' => 'required|exists:filiallar,id',
            'user_id' => 'required|exists:users,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:tovarlar,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ];
    }   

    public function messages(): array
    {
        return [
            'branch_id.required' => 'Filial tanlanishi kerak',
            'user_id.required' => 'Foydalanuvchi kerak',
            'products.required' => 'Kamida bitta mahsulot kiriting',
            'products.*.product_id.exists' => 'Mahsulot topilmadi',
        ];
    }
}
   