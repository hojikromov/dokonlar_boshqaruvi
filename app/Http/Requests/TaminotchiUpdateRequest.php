<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaminotchiUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $taminotchiId = $this->route('taminotchi');
        return [
            'name' => 'sometimes|string|max:70',
            'phone' => [
                'sometimes',
                'regex:/^\+998\s\d{2}\s\d{3}\s\d{2}\s\d{2}$/',
                Rule::unique('taminotchilar', 'phone')->ignore($taminotchiId),
            ],
            'address' => 'sometimes|string|max:70',
        ];
    }

    public function messages(): array      
    {
        return [
            'name.string' => 'Taminotchi nomi matn bo\'lishi kerak',
            'name.max' => 'Taminotchi nomi 70 ta belgidan oshmasligi kerak',

            'phone.regex' => 'Telefon raqami +998 90 123 45 67 formatida kiritilishi kerak',
            'phone.unique' => 'Bu raqam oldindan mavjud',

            'address.string' => 'Manzil matn bo\'lishi kerak',
            'address.max' => 'Manzil 70 ta belgidan oshmasligi kerak',
        ];
    }
}
