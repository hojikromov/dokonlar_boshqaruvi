<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TovarUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:50',
            'category_id' => 'sometimes|exists:kategoriyalar,id',
            'supplier_id' => 'sometimes|exists:taminotchilar,id',
            'buy_price' => 'sometimes|numeric|min:0',
            'sell_price' => 'sometimes|numeric|min:0',
        ];
    }

    /**  
     * Custom error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.string' => 'Tovar nomi string bo\'lishi kerak',
            'name.max' => 'Tovar nomi maksimal 50 ta belgi bo\'lishi mumkin',

            'category_id.exists' => 'Bunday ID\'li Kategoriya mavjud emas',
            'supplier_id.exists' => 'Bunday ID\'li Taminotchi mavjud emas',

            'buy_price.numeric' => 'Sotib olish narxi raqam bo\'lishi kerak',
            'buy_price.min' => 'Sotib olish narxi 0 dan kam bo\'lolmaydi',
  
            'sell_price.numeric' => 'Sotish narxi raqam bo\'lishi kerak',
            'sell_price.min' => 'Sotish narxi 0 dan kam bo\'lolmaydi',
        ];
    }   
}
