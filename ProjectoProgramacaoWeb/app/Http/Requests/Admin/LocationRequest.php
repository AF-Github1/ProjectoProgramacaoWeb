<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LocationRequest extends FormRequest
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
        $isTech = $this->input('type') === 'technician';

        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'type' => ['required', 'string', Rule::in(['warehouse', 'technician'])],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'id_technician' => [
                $isTech ? 'required' : 'nullable',
                'integer',
                'exists:technician,id_technician',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Indique o nome do local.',
            'address.required' => 'Indique a morada.',
            'type.in' => 'O tipo deve ser armazém ou base de técnico.',
            'id_technician.required' => 'Selecione o técnico associado a esta base.',
        ];
    }
}
