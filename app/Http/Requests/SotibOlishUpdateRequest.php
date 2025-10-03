<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SotibOlishUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {  
        return [
            'supplier_id' => 'sometimes|exists:taminotchilar,id',
            'product_id' => 'sometimes|exists:tovarlar,id',
            'quantity' => 'sometimes|integer|min:1',
            'unit_price' => 'sometimes|numeric|min:0',
        ];      
    }

    public function messages(): array
    {   
        return [
            'supplier_id.exists' => 'Bunday ID li Taminotchi mavjud emas',
            'product_id.exists' => 'Bunday ID li Mahsulot mavjud emas',
            'quantity.integer' => 'Miqdor butun son bo\'lishi kerak',
            'quantity.min' => 'Miqdor 1 dan kam bo\'lolmaydi',
            'unit_price.numeric' => 'Bir dona narxi raqam bo\'lishi kerak',
            'unit_price.min' => 'Bir dona narxi 0 dan kam bololmaydi',
        ];
    }
} 
