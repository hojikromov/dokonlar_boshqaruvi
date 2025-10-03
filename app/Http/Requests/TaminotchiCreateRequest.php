<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaminotchiCreateRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:70',
            'phone' => [
                'nullable',
                'regex:/^\+998\s\d{2}\s\d{3}\s\d{2}\s\d{2}$/',
                'unique:taminotchilar,phone',
            ],
            'address' => 'required|string|max:70',                                                                   
        ];
    }
        
    /**  
     * Custom messages for validation errors.
     */ 
    public function messages(): array
    {
        return [
            'name.required' => 'Taminotchi nomi majburiy',
            'name.string' => 'Taminotchi nomi matn bo\'lishi kerak',
            'name.max' => 'Taminotchi nomi 70 ta belgidan oshmasligi kerak',

            'phone.regex' => 'Telefon raqami faqat +998 90 123 45 67 formatida bo\'lishi kerak',
            'phone.unique' => 'Bu telefon raqami oldindan mavjud',

            'address.required' => 'Manzil majburiy',
            'address.string' => 'Manzil matn bo\'lishi kerak',
            'address.max' => 'Manzil 70 ta belgidan oshmasligi kerak',
        ];
    }
}
  