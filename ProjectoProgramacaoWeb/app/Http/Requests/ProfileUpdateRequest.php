<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileUpdateRequest extends FormRequest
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
        $client = $this->user('client');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('client', 'email')->ignore($client?->id_user, 'id_user'),
                'unique:admin,email',
            ],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'current_password' => ['nullable', 'required_with:password', 'current_password:client'],
            'password' => ['nullable', 'string', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
            'address' => 'morada',
            'current_password' => 'palavra-passe atual',
            'password' => 'nova palavra-passe',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Este endereço de e-mail já está registado noutra conta.',
            'current_password.required_with' => 'Indique a sua palavra-passe atual para definir uma nova.',
            'current_password.current_password' => 'A palavra-passe atual está incorreta.',
            'password.confirmed' => 'A confirmação da nova palavra-passe não coincide.',
        ];
    }
}
