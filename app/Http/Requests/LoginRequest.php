<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'username' => 'required|string|max:50',  
            'password' => 'required|string|min:4',
        ];
    }
    
    public function messages(): array
    {
        return [
            'username.required' => "Username kiritish majburiy",
            'username.string' => "Username string bo'lishi kerak",
            'username.max' => "Username 50 ta belgidan oshmasligi kerak",

            'password.required' => "Password kiritish majburiy",
            'password.string' => "Password string bolishi kerak",
            'password.min' => "Password kamida 4 ta belgidan iborat bo'lishi kerak",
        ];
    }
}     
 