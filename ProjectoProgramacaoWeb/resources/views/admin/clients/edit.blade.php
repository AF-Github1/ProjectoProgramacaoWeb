@extends('layouts.app')

@section('title', 'Editar cliente — ' . $client->name)

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Início', 'href' => route('home')],
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Clientes', 'href' => route('admin.clients.index')],
        ['label' => $client->name, 'href' => route('admin.clients.show', $client)],
        ['label' => 'Editar'],
    ]" />

    <div class="mx-auto max-w-2xl">
        <div class="mb-6 border-b border-stone-200 pb-4">
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Edição administrativa</p>
            <h1 class="mt-1 font-display text-3xl font-bold tracking-tight text-ink">
                Editar cliente #{{ $client->id_user }}
            </h1>
        </div>

        <x-alert type="warning" :dismissible="false" class="mb-6">
            Alteração administrativa aos dados do cliente. Esta ação será registada no histórico de auditoria.
        </x-alert>

        <x-card>
            <form method="POST" action="{{ route('admin.clients.update', $client) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-label for="client-name" :required="true">Nome</x-label>
                    <x-input
                        id="client-name"
                        name="name"
                        type="text"
                        value="{{ old('name', $client->name) }}"
                        :has-error="$errors->has('name')"
                        required
                        class="mt-1.5"
                    />
                    <x-field-error name="name" />
                </div>

                <div>
                    <x-label for="client-email" :required="true">E-mail</x-label>
                    <x-input
                        id="client-email"
                        name="email"
                        type="email"
                        value="{{ old('email', $client->email) }}"
                        :has-error="$errors->has('email')"
                        required
                        class="mt-1.5"
                    />
                    <x-field-error name="email" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-label for="client-phone" :required="true">Telefone</x-label>
                        <x-input
                            id="client-phone"
                            name="phone"
                            type="text"
                            value="{{ old('phone', $client->phone) }}"
                            :has-error="$errors->has('phone')"
                            required
                            class="mt-1.5"
                        />
                        <x-field-error name="phone" />
                    </div>

                    <div>
                        <x-label for="client-address">Morada</x-label>
                        <x-input
                            id="client-address"
                            name="address"
                            type="text"
                            value="{{ old('address', $client->address) }}"
                            :has-error="$errors->has('address')"
                            class="mt-1.5"
                        />
                        <x-field-error name="address" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 border-t border-stone-200 pt-5 sm:grid-cols-2">
                    <div>
                        <x-label for="client-password">Nova palavra-passe (opcional)</x-label>
                        <x-input
                            id="client-password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            :has-error="$errors->has('password')"
                            class="mt-1.5"
                        />
                        <x-field-error name="password" />
                    </div>

                    <div>
                        <x-label for="client-password-confirmation">Confirmar palavra-passe</x-label>
                        <x-input
                            id="client-password-confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            class="mt-1.5"
                        />
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-stone-200 pt-5">
                    <x-button :href="route('admin.clients.show', $client)" variant="ghost">
                        Cancelar
                    </x-button>

                    <x-button type="submit" variant="primary" size="lg">
                        Guardar alterações
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
