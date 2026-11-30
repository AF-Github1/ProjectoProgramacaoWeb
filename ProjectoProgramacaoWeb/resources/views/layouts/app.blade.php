<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Alugueres Construção Civil Lda.'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:500,600,700|inter:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface-muted text-ink antialiased">
    @include('partials.utility-bar')
    @include('partials.header')
    @include('partials.category-nav')

    @if (auth('admin')->check())
        @include('partials.admin-nav')
    @endif

    <main class="flex-1">
        @include('partials.flash')

        @hasSection('full-width')
            @yield('full-width')
        @endif

        @hasSection('content')
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                @yield('content')
            </div>
        @endif
    </main>

    @include('partials.footer')
</body>
</html>
