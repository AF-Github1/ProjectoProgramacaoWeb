@php $isEdit = isset($adminUser); @endphp

<div class="space-y-5">
    <div>
        <x-label for="adm-name" :required="true">Nome</x-label>
        <x-input id="adm-name" name="name" type="text" value="{{ old('name', $adminUser->name ?? '') }}" :has-error="$errors->has('name')" required class="mt-1.5" />
        <x-field-error name="name" />
    </div>

    <div>
        <x-label for="adm-email" :required="true">E-mail</x-label>
        <x-input id="adm-email" name="email" type="email" value="{{ old('email', $adminUser->email ?? '') }}" :has-error="$errors->has('email')" required class="mt-1.5" />
        <x-field-error name="email" />
    </div>

    <div>
        <x-label for="adm-perm" :required="true">Nível de permissão</x-label>
        <x-select id="adm-perm" name="permission" :has-error="$errors->has('permission')" required class="mt-1.5">
            @foreach ($permissions as $perm)
                <option value="{{ $perm->value }}" @selected(old('permission', isset($adminUser) ? $adminUser->permission->value : 'partial') === $perm->value)>
                    {{ $perm->label() }} ({{ $perm->value }})
                </option>
            @endforeach
        </x-select>
        <x-field-error name="permission" />
    </div>

    <div class="grid grid-cols-1 gap-4 border-t border-stone-200 pt-5 sm:grid-cols-2">
        <div>
            <x-label for="adm-pass" :required="! $isEdit">{{ $isEdit ? 'Nova palavra-passe (opcional)' : 'Palavra-passe' }}</x-label>
            <x-input id="adm-pass" name="password" type="password" :required="! $isEdit" :has-error="$errors->has('password')" autocomplete="new-password" class="mt-1.5" />
            <x-field-error name="password" />
        </div>
        <div>
            <x-label for="adm-pass-conf" :required="! $isEdit">Confirmar palavra-passe</x-label>
            <x-input id="adm-pass-conf" name="password_confirmation" type="password" :required="! $isEdit" autocomplete="new-password" class="mt-1.5" />
        </div>
    </div>
</div>
