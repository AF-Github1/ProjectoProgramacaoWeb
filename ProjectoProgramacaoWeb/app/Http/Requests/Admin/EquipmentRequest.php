<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EquipmentRequest extends FormRequest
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
            'cat_code' => ['required', 'integer', 'exists:specification,cat_code'],
            'id_category' => ['required', 'integer', 'exists:category,id_category'],
            'id_location' => [
                'required',
                'integer',
                Rule::exists('location', 'id_location')->where('type', 'warehouse'),
            ],
            'acquired_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];

        if ($isCreate) {
            $rules['pin'] = ['required', 'integer', 'min:1', 'unique:equipment,pin'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pin.required' => 'Indique o número PIN único do equipamento.',
            'pin.unique' => 'Já existe um equipamento registado com este PIN.',
            'cat_code.exists' => 'A especificação selecionada não existe.',
            'id_category.exists' => 'A categoria selecionada não existe.',
            'id_location.exists' => 'O local selecionado deve ser um armazém válido.',
            'acquired_date.required' => 'Indique a data de aquisição.',
        ];
    }
}
