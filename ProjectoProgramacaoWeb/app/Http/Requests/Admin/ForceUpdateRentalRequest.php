<?php

namespace App\Http\Requests\Admin;

use App\Enums\RentalStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ForceUpdateRentalRequest extends FormRequest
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
        $statuses = array_map(fn (RentalStatus $s): string => $s->value, RentalStatus::cases());

        return [
            'rental_date' => ['required', 'date'],
            'max_return_date' => ['required', 'date', 'after_or_equal:rental_date'],
            'return_date' => ['nullable', 'date'],
            'price' => ['required', 'numeric', 'min:0'],
            'order_status' => ['required', 'string', Rule::in($statuses)],
            'description' => ['nullable', 'string', 'max:1000'],
            'reason' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'rental_date' => 'data de início',
            'max_return_date' => 'data prevista de devolução',
            'return_date' => 'data efetiva de devolução',
            'price' => 'preço',
            'order_status' => 'estado',
            'description' => 'descrição',
            'reason' => 'motivo',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reason.required' => 'É obrigatório indicar o motivo da alteração forçada.',
            'reason.min' => 'O motivo deve ter pelo menos 3 caracteres.',
            'max_return_date.after_or_equal' => 'A data prevista de devolução deve ser igual ou posterior à data de início.',
        ];
    }
}
