<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-neutral-50 text-neutral-900 antialiased">
    @php
        $currentAdmin = auth('admin')->user();
        $currentClient = auth('client')->user();
        $currentUser = $currentAdmin ?? $currentClient;
    @endphp

    <header class="border-b border-neutral-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight">
                {{ config('app.name') }}
            </a>

            <nav class="flex items-center gap-4 text-sm">
                @if ($currentUser)
                    @if ($currentAdmin)
                        <a href="{{ route('admin.dashboard') }}" class="font-medium hover:underline">
                            Administração ({{ $currentAdmin->name }})
                        </a>
                    @else
                        <a href="{{ route('client.dashboard') }}" class="font-medium hover:underline">
                            {{ $currentClient->name }}
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded border border-neutral-300 px-3 py-1.5 font-medium hover:bg-neutral-100">
                            Terminar sessão
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="font-medium hover:underline">Entrar</a>
                    <a href="{{ route('register') }}" class="rounded bg-neutral-900 px-3 py-1.5 font-medium text-white hover:bg-neutral-800">
                        Registar
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (request()->hasSession() && session('status'))
            <div role="status" class="mb-6 rounded border border-neutral-300 bg-white px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
