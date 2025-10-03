<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TovarCreateRequest extends FormRequest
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
            'name' => 'required|string|max:50',
            'category_id' => 'required|exists:kategoriyalar,id',
            'supplier_id' => 'required|exists:taminotchilar,id',
            'buy_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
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
            'name.required' => 'Tovar nomi kiritilishi shart',
            'name.string' => 'Tovar nomi string bolishi kerak.',
            'name.max' => 'Tovar nomi maksimal 50 ta belgi bololadi',

            'category_id.required' => 'Kategoriya tanlanishi shart',
            'category_id.exists' => 'Bunday ID\'li Kategoriya mavjud emas',

            'supplier_id.required' => 'Taminotchi tanlanishi shart',
            'supplier_id.exists' => 'Bunday ID\'li Taminotchi mavjud emas',

            'buy_price.required' => 'Sotib olish narxi kiritilishi shart',
            'buy_price.numeric' => 'Sotib olish narxi raqam bo\'lishi kerak',
            'buy_price.min' => 'Sotib olish narxi 0 dan kam bololmaydi',

            'sell_price.required' => 'Sotish narxi kiritilishi shart',
            'sell_price.numeric' => 'Sotish narxi butun musbat son bolishi kerak',
            'sell_price.min' => 'Sotish narxi 0 dan kam bo\'lmasin',
        ];
    }
}
