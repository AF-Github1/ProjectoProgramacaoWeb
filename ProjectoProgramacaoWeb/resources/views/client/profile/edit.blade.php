@extends('layouts.app')

@section('title', 'O meu perfil — Alugueres Construção Civil Lda.')

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Início', 'href' => route('home')],
        ['label' => 'Painel do cliente', 'href' => route('client.dashboard')],
        ['label' => 'Perfil'],
    ]" />

    <div class="mx-auto max-w-2xl">
        <div class="mb-6 border-b border-stone-200 pb-4">
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Dados da conta</p>
            <h1 class="mt-1 font-display text-3xl font-bold tracking-tight text-ink">
                O meu perfil
            </h1>
        </div>

        <x-card>
            <form method="POST" action="{{ route('client.profile.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <h2 class="font-display text-base font-bold text-ink">Informação pessoal</h2>

                    <div>
                        <x-label for="profile-name" :required="true">Nome completo</x-label>
                        <x-input
                            id="profile-name"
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
                        <x-label for="profile-email" :required="true">E-mail</x-label>
                        <x-input
                            id="profile-email"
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
                            <x-label for="profile-phone" :required="true">Telefone</x-label>
                            <x-input
                                id="profile-phone"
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
                            <x-label for="profile-address">Morada</x-label>
                            <x-input
                                id="profile-address"
                                name="address"
                                type="text"
                                value="{{ old('address', $client->address) }}"
                                :has-error="$errors->has('address')"
                                class="mt-1.5"
                            />
                            <x-field-error name="address" />
                        </div>
                    </div>
                </div>

                <div class="space-y-4 border-t border-stone-200 pt-6">
                    <div>
                        <h2 class="font-display text-base font-bold text-ink">Alterar palavra-passe (opcional)</h2>
                        <p class="text-xs text-ink-muted">
                            Deixe em branco caso não pretenda alterar a sua palavra-passe atual.
                        </p>
                    </div>

                    <div>
                        <x-label for="profile-current-password">Palavra-passe atual</x-label>
                        <x-input
                            id="profile-current-password"
                            name="current_password"
                            type="password"
                            autocomplete="current-password"
                            :has-error="$errors->has('current_password')"
                            class="mt-1.5"
                        />
                        <x-field-error name="current_password" />
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <x-label for="profile-password">Nova palavra-passe</x-label>
                            <x-input
                                id="profile-password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                :has-error="$errors->has('password')"
                                class="mt-1.5"
                            />
                            <x-field-error name="password" />
                        </div>

                        <div>
                            <x-label for="profile-password-confirmation">Confirmar nova palavra-passe</x-label>
                            <x-input
                                id="profile-password-confirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                class="mt-1.5"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-stone-200 pt-5">
                    <x-button :href="route('client.dashboard')" variant="ghost">
                        Voltar ao painel
                    </x-button>

                    <x-button type="submit" variant="primary" size="lg">
                        Guardar alterações
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
