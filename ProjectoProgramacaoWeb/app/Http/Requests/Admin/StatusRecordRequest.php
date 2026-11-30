<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StatusRecordRequest extends FormRequest
{
    public const STATUSES = [
        'manutenção' => 'Manutenção',
        'avaria' => 'Avaria',
        'inspeção' => 'Inspeção',
        'outro' => 'Outro',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'pin' => ['required', 'integer', 'exists:equipment,pin'],
            'status' => ['required', 'string', Rule::in(array_keys(self::STATUSES))],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pin.required' => 'Selecione o equipamento.',
            'pin.exists' => 'O equipamento selecionado não existe.',
            'status.in' => 'O tipo de indisponibilidade selecionado não é válido.',
            'start_date.required' => 'Indique a data de início.',
            'end_date.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
        ];
    }
}
