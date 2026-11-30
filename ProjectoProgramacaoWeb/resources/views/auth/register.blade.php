@extends('layouts.app')

@section('title', 'Registar — ' . config('app.name'))

@section('content')
    <div class="mx-auto max-w-md rounded border border-neutral-200 bg-white p-6">
        <h1 class="text-xl font-bold">Criar conta de cliente</h1>
        <p class="mt-1 text-sm text-neutral-600">
            Preencha os seus dados para alugar equipamento.
        </p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium">Nome</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    class="mt-1 block w-full rounded border border-neutral-300 px-3 py-2 text-sm"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    class="mt-1 block w-full rounded border border-neutral-300 px-3 py-2 text-sm"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium">Telefone</label>
                <input
                    id="phone"
                    name="phone"
                    type="text"
                    value="{{ old('phone') }}"
                    required
                    autocomplete="tel"
                    class="mt-1 block w-full rounded border border-neutral-300 px-3 py-2 text-sm"
                >
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address" class="block text-sm font-medium">Morada (opcional)</label>
                <input
                    id="address"
                    name="address"
                    type="text"
                    value="{{ old('address') }}"
                    autocomplete="street-address"
                    class="mt-1 block w-full rounded border border-neutral-300 px-3 py-2 text-sm"
                >
                @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium">Palavra-passe</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="mt-1 block w-full rounded border border-neutral-300 px-3 py-2 text-sm"
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium">Confirmar palavra-passe</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="mt-1 block w-full rounded border border-neutral-300 px-3 py-2 text-sm"
                >
            </div>

            <button type="submit" class="w-full rounded bg-neutral-900 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-800">
                Registar
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-neutral-600">
            Já tem conta?
            <a href="{{ route('login') }}" class="font-medium underline">Iniciar sessão</a>
        </p>
    </div>
@endsection
