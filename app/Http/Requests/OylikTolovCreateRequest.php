<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OylikTolovCreateRequest extends FormRequest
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
            'user_id' => 'required|exists:users,id',
            'branch_id' => 'nullable|exists:filiallar,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|text',
        ];         
    }

    public function messages(): array 
    {
        return [
            'user_id.required' => "User ID majburiy",
            'user_id.exists' => "Ushbu ID li user mavjud emas",
            'branch_id.exists' => "Bunday ID li filial mavjud emas",
            'amount.required' => "Miqdor majburiy",
            'amount.numeric' => "Miqdor son bo\'lishi kerak",
            'amount.min' => "Miqdor manfiy bo\'lishi mumkin emas",
            'description.string' => "Izoh matn bo\'lishi kerak",
        ];
    }
}  
