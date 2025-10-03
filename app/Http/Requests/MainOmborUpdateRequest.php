<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MainOmborUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }               

    public function rules(): array
    {
        return [
            'product_id' => [
                'sometimes', 
                'exists:tovarlar,id',
                Rule::unique('main_ombor', 'product_id')->ignore($this->route('id')),
            ],
            'quantity'   => 'sometimes|integer|min:0',    
        ];
    }            

    public function messages(): array
    {
        return [
            'product_id.exists' => 'Bunday ID li mahsulot mavjud emas',
            'product_id.unique' => 'Bu mahsulot omborda allaqachon mavjud',

            'quantity.integer' => 'Miqdor butun son bolishi kerak',
            'quantity.min' => 'Miqdor 0 dan kam bolmasligi kerak',
        ];
    }
}
