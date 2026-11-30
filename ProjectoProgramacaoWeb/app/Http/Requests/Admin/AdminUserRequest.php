<?php

namespace App\Http\Requests\Admin;

use App\Enums\AdminPermission;
use App\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminUserRequest extends FormRequest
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
        /** @var ?Admin $admin */
        $admin = $this->route('admin');
        $isCreate = $this->isMethod('POST');
        $permissions = array_map(fn (AdminPermission $p): string => $p->value, AdminPermission::cases());

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('admin', 'email')->ignore($admin?->id_admin, 'id_admin'),
                'unique:client,email',
            ],
            'permission' => ['required', 'string', Rule::in($permissions)],
            'password' => [
                $isCreate ? 'required' : 'nullable',
                'string',
                'confirmed',
                Password::defaults(),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Indique o nome do administrador.',
            'email.unique' => 'Este endereço de e-mail já está registado noutra conta.',
            'permission.in' => 'O nível de permissão selecionado não é válido.',
            'password.required' => 'Defina uma palavra-passe para o novo administrador.',
            'password.confirmed' => 'A confirmação da palavra-passe não coincide.',
        ];
    }
}
