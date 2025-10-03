<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SotibOlishCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {  
        return [
            'supplier_id' => 'required|exists:taminotchilar,id',
            'product_id' => 'required|exists:tovarlar,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ];
    }      

    public function messages(): array
    {
        return [
            'supplier_id.required' => 'Taminotchi tanlanishi shart',
            'supplier_id.exists' => 'Bunday ID li Taminotchi mavjud emas',

            'product_id.required' => 'Mahsulot tanlanishi shart',
            'product_id.exists' => 'Bunday ID li Mahsulot mavjud emas',

            'quantity.required' => 'Miqdor kiritilishi shart',
            'quantity.integer' => 'Miqdor butun son bo\'lishi kerak',
            'quantity.min' => 'Miqdor 1 dan kam bo\'lolmaydi',

            'unit_price.required' => 'Bir dona narxi kiritilishi shart',
            'unit_price.numeric' => 'Bir dona narxi raqam bo\'lishi kerak',
            'unit_price.min' => 'Bir dona narxi 0 dan kam bo\'lolmaydi',
        ];     
    }
}
   