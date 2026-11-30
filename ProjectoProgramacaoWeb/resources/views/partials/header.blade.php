@php
    $currentAdmin = auth('admin')->user();
    $currentClient = auth('client')->user();
    $catalogUrl = \Illuminate\Support\Facades\Route::has('catalog.index') ? route('catalog.index') : '#';
    $cartUrl = \Illuminate\Support\Facades\Route::has('cart.index') ? route('cart.index') : '#';
    $clientRentalsUrl = \Illuminate\Support\Facades\Route::has('client.rentals.index') ? route('client.rentals.index') : '#';
    $clientWorksitesUrl = \Illuminate\Support\Facades\Route::has('client.worksites.index') ? route('client.worksites.index') : '#';
    $clientProfileUrl = \Illuminate\Support\Facades\Route::has('client.profile.edit') ? route('client.profile.edit') : '#';
@endphp

<header class="border-b border-stone-200 bg-surface">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        {{-- Brand mark: sharp black square placeholder + company name --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="relative flex h-10 w-10 shrink-0 items-center justify-center bg-secondary" aria-hidden="true">
                <span class="h-3 w-3 bg-brand-500"></span>
            </span>
            <span class="flex flex-col leading-tight">
                <span class="font-display text-base font-bold tracking-tight text-ink sm:text-lg">
                    Alugueres Construção Civil Lda.
                </span>
                <span class="text-[11px] font-medium uppercase tracking-widest text-ink-muted">
                    Equipamento &amp; Maquinaria · Açores
                </span>
            </span>
        </a>

        {{-- Main Search Input --}}
        <form action="{{ $catalogUrl }}" method="GET" class="order-3 flex w-full md:order-2 md:max-w-md lg:max-w-lg">
            <label for="header-search" class="sr-only">Pesquisar equipamento</label>
            <input
                id="header-search"
                name="q"
                type="search"
                value="{{ request('q') }}"
                placeholder="Pesquisar por modelo, marca, categoria ou PIN..."
                class="input border-r-0"
            >
            <button type="submit" class="btn btn-primary shrink-0 px-4">
                Pesquisar
            </button>
        </form>

        {{-- Right actions: Cart (never for admins) + Account Dropdown + Mobile Menu Toggle --}}
        <div class="order-2 flex items-center gap-3 md:order-3">
            @unless ($currentAdmin)
                <a
                    href="{{ $cartUrl }}"
                    class="relative inline-flex items-center gap-2 border border-stone-300 bg-surface px-3 py-2 text-sm font-semibold text-ink hover:border-brand-500"
                    aria-label="Carrinho de aluguer"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="square" stroke-linejoin="miter" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9h14M10 21a1 1 0 11-2 0 1 1 0 012 0zm10 0a1 1 0 11-2 0 1 1 0 012 0z" />
                    </svg>
                    <span class="hidden sm:inline">Carrinho</span>
                    <span class="inline-flex min-w-5 items-center justify-center bg-brand-500 px-1.5 py-0.5 text-xs font-bold text-secondary">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>
            @endunless

            @if ($currentClient || $currentAdmin)
                <div class="relative" data-dropdown>
                    <button
                        type="button"
                        data-dropdown-toggle
                        aria-expanded="false"
                        class="btn btn-secondary text-xs sm:text-sm"
                    >
                        <span class="max-w-32 truncate">{{ ($currentAdmin ?? $currentClient)->name }}</span>
                        <span aria-hidden="true">▾</span>
                    </button>

                    <div
                        data-dropdown-panel
                        class="absolute right-0 z-40 mt-1 hidden w-56 border border-stone-300 bg-surface py-1 shadow-lg"
                    >
                        @if ($currentClient)
                            <a href="{{ route('client.dashboard') }}" class="block px-4 py-2 text-sm text-ink hover:bg-brand-50">
                                Painel
                            </a>
                            <a href="{{ $clientRentalsUrl }}" class="block px-4 py-2 text-sm text-ink hover:bg-brand-50">
                                Os meus alugueres
                            </a>
                            <a href="{{ $clientWorksitesUrl }}" class="block px-4 py-2 text-sm text-ink hover:bg-brand-50">
                                As minhas obras
                            </a>
                            <a href="{{ $clientProfileUrl }}" class="block px-4 py-2 text-sm text-ink hover:bg-brand-50">
                                Perfil
                            </a>
                        @else
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-ink hover:bg-brand-50">
                                Painel de administração
                            </a>
                        @endif

                        <div class="my-1 border-t border-stone-200"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-semibold text-status-overdue hover:bg-status-overdue-bg">
                                Terminar sessão
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-secondary hidden text-xs sm:inline-flex">
                    Entrar
                </a>
            @endif

            <button
                type="button"
                data-mobile-menu-toggle="mobile-category-menu"
                aria-expanded="false"
                aria-label="Abrir menu de categorias"
                class="inline-flex items-center justify-center border border-stone-300 p-2 text-ink hover:border-brand-500 lg:hidden"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="square" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>
</header>
