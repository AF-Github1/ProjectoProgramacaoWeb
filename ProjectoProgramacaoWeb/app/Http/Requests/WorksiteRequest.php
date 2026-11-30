<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorksiteRequest extends FormRequest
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
        $municipalities = array_keys(config('rentals.municipalities', []));

        return [
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'municipality' => ['required', 'string', Rule::in($municipalities)],
        ];
    }

    /**
     * @return array{0: float, 1: float}
     */
    public function coordinates(): array
    {
        $municipality = (string) $this->validated('municipality');
        $coords = config("rentals.municipalities.{$municipality}", [37.7412, -25.6756]);

        return [(float) $coords[0], (float) $coords[1]];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nome da obra',
            'address' => 'morada',
            'postal_code' => 'código postal',
            'municipality' => 'concelho',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Indique um nome identificador para a obra.',
            'address.required' => 'Indique a morada da obra.',
            'municipality.required' => 'Selecione o concelho da obra.',
            'municipality.in' => 'O concelho selecionado não é válido.',
        ];
    }
}
