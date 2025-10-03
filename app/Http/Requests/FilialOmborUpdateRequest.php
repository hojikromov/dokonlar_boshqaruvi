<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilialOmborUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // foydalanuvchi ruxsatini beramiz
    }

    public function rules(): array
    {
        return [
            'branch_id' => [
                'sometimes',
                'required',
                'exists:filiallar,id',
            ],
            'product_id' => [
                'sometimes',
                'required',
                'exists:tovarlar,id',
                Rule::unique('filial_ombor')
                    ->ignore($this->route('filial_ombor'))
                    ->where(function ($query) {
                        return $query->where('branch_id', $this->branch_id);
                    }),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required' => 'Filial tanlanishi shart',
            'branch_id.exists' => 'Bunday ID li filial mavjud emas',

            'product_id.required' => 'Mahsulot tanlanishi shart',
            'product_id.exists' => 'Bunday ID li mahsulot mavjud emas',
            'product_id.unique' => 'Bu mahsulot ushbu filial omborida allaqachon mavjud',
        ];
    }       
}
