<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MainKassaRequest extends FormRequest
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
            'balance' => 'required|numeric|min:0', 
        ];
    }
   
    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'balance.required' => 'Main kassadagi balansni kiriting',
            'balance.numeric' => 'Balans faqat raqam bo\'lishi kerak',
            'balance.min' => 'Balans manfiy bolishi mumkin emas',
        ];
    }      
}
