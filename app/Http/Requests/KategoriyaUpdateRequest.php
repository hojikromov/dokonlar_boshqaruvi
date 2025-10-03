<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriyaUpdateRequest extends FormRequest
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
            'name' => [
                'required',
                'string',    
                'max:30',
                Rule::unique('kategoriyalar', 'name')->ignore($this->route('kategoriya')),
            ],
        ];   
    }        

    public function messages(): array
    {
        return [
            'name.required' => 'Kategoriya nomi majburiy',
            'name.string' => 'Kategoriya nomi matn bo\'lishi kerak',
            'name.max' => 'Kategoriya nomi 30 ta belgidan oshmasligi kerak',
            'name.unique' => 'Bunday kategoriya avvaldan mavjud',
        ];
    }
}
