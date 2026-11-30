<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SpecificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $isCreate = $this->isMethod('POST');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'weight' => ['required', 'numeric', 'min:0'],
            'dimension' => ['required', 'string', 'max:255'],
            'consumption_type' => ['required', 'string', 'max:100'],
            'time_price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];

        if ($isCreate) {
            $rules['cat_code'] = ['required', 'integer', 'min:1', 'unique:specification,cat_code'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cat_code.required' => 'Indique o código de catálogo único.',
            'cat_code.unique' => 'Já existe uma especificação com este código de catálogo.',
            'name.required' => 'Indique o nome do modelo.',
            'brand.required' => 'Indique a marca.',
            'time_price.required' => 'Indique o preço diário.',
        ];
    }
}
