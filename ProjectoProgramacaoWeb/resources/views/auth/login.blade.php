@extends('layouts.app')

@section('title', 'Entrar — ' . config('app.name'))

@section('content')
    <div class="mx-auto max-w-md rounded border border-neutral-200 bg-white p-6">
        <h1 class="text-xl font-bold">Iniciar sessão</h1>
        <p class="mt-1 text-sm text-neutral-600">
            Aceda com a sua conta de cliente ou administrador.
        </p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    class="mt-1 block w-full rounded border border-neutral-300 px-3 py-2 text-sm"
                >
                @error('email')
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
                    autocomplete="current-password"
                    class="mt-1 block w-full rounded border border-neutral-300 px-3 py-2 text-sm"
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    @checked(old('remember'))
                    class="rounded border-neutral-300"
                >
                <label for="remember" class="text-sm text-neutral-700">Manter sessão iniciada</label>
            </div>

            <button type="submit" class="w-full rounded bg-neutral-900 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-800">
                Entrar
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-neutral-600">
            Ainda não tem conta?
            <a href="{{ route('register') }}" class="font-medium underline">Criar conta</a>
        </p>
    </div>
@endsection
