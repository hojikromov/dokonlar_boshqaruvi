<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilialUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // foydalanuvchi ruxsat oladi
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:60',
            'address' => 'sometimes|nullable|string|max:60',
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Filial nomi kiritilishi shart',
            'name.string' => 'Filial nomi matn bo\'lishi kerak',
            'name.max' => 'Filial nomi maksimal 60 ta belgi bo\'ladi',

            'address.string' => 'Manzil matn bo\'lishi kerak',
            'address.max' => 'Manzil maksimal 60 ta belgi bo\'ladi',
        ];
    }
}
