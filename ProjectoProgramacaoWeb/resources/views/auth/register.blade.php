@extends('layouts.app')

@section('title', 'Criar conta — ' . config('app.name'))

@section('content')
    <div class="mx-auto max-w-4xl border border-stone-200 bg-surface shadow-sm md:grid md:grid-cols-12">
        {{-- Brand Side Panel (desktop) --}}
        <div class="hidden flex-col justify-between border-r-4 border-brand-500 bg-secondary p-8 text-white md:col-span-5 md:flex">
            <div>
                <div class="flex h-12 w-12 items-center justify-center border border-stone-700 bg-secondary-soft" aria-hidden="true">
                    <span class="h-4 w-4 bg-brand-500"></span>
                </div>
                <h2 class="mt-6 font-display text-2xl font-bold leading-tight text-white">
                    Comece a alugar em minutos.
                </h2>
                <ul class="mt-5 space-y-3 text-sm text-stone-300">
                    <li class="flex items-start gap-2">
                        <span class="font-bold text-brand-400">■</span>
                        <span>Orçamento dinâmico com entrega em obra.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="font-bold text-brand-400">■</span>
                        <span>Histórico completo e estatísticas de utilização.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="font-bold text-brand-400">■</span>
                        <span>Suporte técnico em obra incluído no contrato.</span>
                    </li>
                </ul>
            </div>

            <div class="border-t border-secondary-soft pt-5 text-xs text-stone-400">
                Alugueres Construção Civil Lda. · Açores
            </div>
        </div>

        {{-- Register Form --}}
        <div class="p-6 sm:p-8 md:col-span-7">
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Registo de cliente</p>
            <h1 class="mt-1 font-display text-2xl font-bold text-ink">Criar conta de cliente</h1>
            <p class="mt-1 text-sm text-ink-muted">
                Preencha os seus dados para reservar equipamento.
            </p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <x-label for="name" required>Nome completo ou empresa</x-label>
                    <x-input
                        id="name"
                        name="name"
                        type="text"
                        :value="old('name')"
                        :has-error="$errors->has('name')"
                        required
                        autofocus
                        autocomplete="name"
                        class="mt-1.5"
                    />
                    <x-field-error name="name" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-label for="email" required>E-mail</x-label>
                        <x-input
                            id="email"
                            name="email"
                            type="email"
                            :value="old('email')"
                            :has-error="$errors->has('email')"
                            required
                            autocomplete="email"
                            class="mt-1.5"
                        />
                        <x-field-error name="email" />
                    </div>

                    <div>
                        <x-label for="phone" required>Telefone</x-label>
                        <x-input
                            id="phone"
                            name="phone"
                            type="text"
                            :value="old('phone')"
                            :has-error="$errors->has('phone')"
                            required
                            autocomplete="tel"
                            class="mt-1.5"
                        />
                        <x-field-error name="phone" />
                    </div>
                </div>

                <div>
                    <x-label for="address">Morada (opcional)</x-label>
                    <x-input
                        id="address"
                        name="address"
                        type="text"
                        :value="old('address')"
                        :has-error="$errors->has('address')"
                        autocomplete="street-address"
                        class="mt-1.5"
                    />
                    <x-field-error name="address" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-label for="password" required>Palavra-passe</x-label>
                        <x-input
                            id="password"
                            name="password"
                            type="password"
                            :has-error="$errors->has('password')"
                            required
                            autocomplete="new-password"
                            class="mt-1.5"
                        />
                        <x-field-error name="password" />
                    </div>

                    <div>
                        <x-label for="password_confirmation" required>Confirmar palavra-passe</x-label>
                        <x-input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="mt-1.5"
                        />
                    </div>
                </div>

                <x-button type="submit" variant="primary" size="lg" class="mt-2 w-full">
                    Registar conta
                </x-button>
            </form>

            <p class="mt-6 border-t border-stone-200 pt-5 text-center text-sm text-ink-muted">
                Já tem conta?
                <a href="{{ route('login') }}" class="font-semibold text-ink underline decoration-brand-500 decoration-2 underline-offset-4 hover:text-brand-700">
                    Iniciar sessão
                </a>
            </p>
        </div>
    </div>
@endsection
