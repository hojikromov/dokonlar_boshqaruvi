<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserCreateRequest extends FormRequest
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
            'full_name' => 'required|string|max:50',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:4',
            'role' => 'required|in:super_admin,admin,cashier',
            'oylik_maosh' => 'required|numeric|min:0',
            'branch_id' => 'nullable|exists:filiallar,id',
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
            'full_name.required' => 'Foydalanuvchi ism familyasi majburiy',
            'full_name.string' => 'Ism va Familya matn bo\'lishi kerak',
            'full_name.max' => 'To\'liq ism maksimal 50 ta belgi bo\'loladi',

            'username.required' => 'Foydalanuvchi username kiritilishi shart',
            'username.string' => 'Username matn bo\'lishi kerak',
            'username.max' => 'Username maksimal 50 ta belgi bo\'lishi mumkin',
            'username.unique' => 'Bu username allaqachon mavjud',

            'password.required' => 'Parol kiritilishi shart',
            'password.string' => 'Parol matn bo\'lishi kerak',
            'password.min' => 'Parol kamida 4 ta belgi bo\'lishi kerak',

            'role.required' => 'Rol tanlanishi shart',
            'role.in' => 'Rol super_admin, admin yoki cashier bo\'lishi kerak',

            'oylik_maosh.required' => 'Oylik maosh kiritilishi shart',
            'oylik_maosh.numeric' => 'Oylik maosh raqam bo\'lishi kerak',
            'oylik_maosh.min' => 'Oylik maosh 0 dan kam bo\'lmasligi kerak',

            'branch_id.exists' => 'Bunday ID\'li filial mavjud emas',
        ];
    }
}
