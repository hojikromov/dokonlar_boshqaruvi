<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MainOmborCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:tovarlar,id|unique:main_ombor,product_id',
            'quantity'   => 'required|integer|min:0',                                    
        ];
    }   
          
    public function messages(): array
    {
        return [
            'product_id.required' => 'Mahsulot ID kiritilishi shart',
            'product_id.exists' => 'Bunday ID li mahsulot mavjud emas',
            'product_id.unique' => 'Bu mahsulot omborda allaqachon mavjud',

            'quantity.required' => 'Miqdor kiritilishi shart',
            'quantity.integer' => 'Miqdor butun son bo\'lishi kerak',
            'quantity.min' => 'Miqdor 0 dan kam bo\'lmasligi kerak',
        ];
    }
}