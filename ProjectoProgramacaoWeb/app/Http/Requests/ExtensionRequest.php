<?php

namespace App\Http\Requests;

use App\Models\RentalRecord;
use Illuminate\Support\Facades\Gate;

class ExtensionRequest extends PaymentRequest
{
    public function authorize(): bool
    {
        $rental = $this->route('rental');

        if (! $rental instanceof RentalRecord) {
            return false;
        }

        return Gate::allows('extend', $rental);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var RentalRecord $rental */
        $rental = $this->route('rental');
        $currentMax = $rental->max_return_date->toDateString();

        return array_merge(parent::rules(), [
            'new_until' => ['required', 'date', 'after:'.$currentMax],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return array_merge(parent::attributes(), [
            'new_until' => 'nova data de devolução',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'new_until.required' => 'Indique a nova data prevista de devolução.',
            'new_until.after' => 'A nova data de devolução deve ser posterior à data limite atual.',
        ]);
    }
}
