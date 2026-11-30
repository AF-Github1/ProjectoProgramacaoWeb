<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApiRentalStoreRequest extends FormRequest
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
        $clientId = $this->user()?->id_user;

        return [
            'pins' => ['required', 'array', 'min:1'],
            'pins.*' => ['required', 'integer', 'exists:equipment,pin'],
            'from' => ['required', 'date', 'after_or_equal:today'],
            'until' => ['required', 'date', 'after_or_equal:from'],
            'id_location' => [
                'nullable',
                'integer',
                Rule::exists('location', 'id_location')
                    ->where('id_user', $clientId)
                    ->where('type', 'worksite'),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
