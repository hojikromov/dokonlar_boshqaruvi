<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PulOtkazmaUpdateRequest extends FormRequest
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
            'type' => ['sometimes', 'string', Rule::in(['branch_to_main', 'main_to_supplier'])],
            'branch_id' => 'sometimes|required_if:type,branch_to_main|integer|exists:filiallar,id|nullable',
            'supplier_id' => 'sometimes|required_if:type,main_to_supplier|integer|exists:taminotchilar,id|nullable',
            'amount' => 'sometimes|numeric|min:0.01',
            'description' => 'sometimes|nullable|string'
        ];     
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'type.in' => 'Type "branch_to_main" yoki "main_to_supplier" bo\'lsin',
            'branch_id.required_if' => 'Agar pul o\'tkazmasi filialdan omborga bo\'lsa, filial ID\'si majburiy',
            'branch_id.integer' => 'Filial ID\'si butun son bo\'lishi kerak',
            'branch_id.exists' => 'Bunday ID\'li filial yoq',
            'supplier_id.required_if' => 'Agar pul o\'tkazmasi taminotchiga bo\'lsa, taminotchi ID\'si majburiy',
            'supplier_id.integer' => 'Taminotchi ID\'si butun son bo\'lishi kerak',
            'supplier_id.exists' => 'Bunday ID\'li taminotchi mavjud emas',
            'amount.numeric' => 'Miqdor son bo\'lishi kerak',
            'amount.min' => 'Miqdor 1 dan katta bo\'lishi bolsin',
            'description.string' => 'Izoh matn bo\'lsin'
        ];
    }
}       
