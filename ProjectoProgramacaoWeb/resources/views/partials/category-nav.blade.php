@php
    $hasCatalog = \Illuminate\Support\Facades\Route::has('catalog.index');
    $hasCatalogCategory = \Illuminate\Support\Facades\Route::has('catalog.category');
    $catalogBase = $hasCatalog ? route('catalog.index') : '#';
@endphp

<nav aria-label="Categorias de equipamento" class="border-b border-stone-200 bg-accent-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Desktop horizontal bar --}}
        <ul class="hidden flex-wrap items-center gap-x-6 gap-y-1 py-2.5 text-xs font-semibold uppercase tracking-wide text-ink lg:flex">
            <li>
                <a href="{{ $catalogBase }}" class="border-b-2 border-transparent py-1 text-brand-700 hover:border-brand-500">
                    Todo o catálogo
                </a>
            </li>
            @foreach ($navCategories ?? [] as $category)
                <li>
                    <a
                        href="{{ $hasCatalogCategory ? route('catalog.category', $category) : ($hasCatalog ? route('catalog.index', ['category' => $category->id_category]) : '#') }}"
                        class="border-b-2 border-transparent py-1 hover:border-brand-500 hover:text-brand-700"
                    >
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Mobile collapsible menu --}}
        <div id="mobile-category-menu" class="hidden border-t border-stone-200 py-3 lg:hidden">
            <ul class="grid grid-cols-1 gap-1 text-sm font-medium">
                <li>
                    <a href="{{ $catalogBase }}" class="block px-2 py-1.5 font-semibold text-brand-700 hover:bg-surface">
                        Todo o catálogo
                    </a>
                </li>
                @foreach ($navCategories ?? [] as $category)
                    <li>
                        <a
                            href="{{ $hasCatalogCategory ? route('catalog.category', $category) : ($hasCatalog ? route('catalog.index', ['category' => $category->id_category]) : '#') }}"
                            class="block px-2 py-1.5 text-ink hover:bg-surface"
                        >
                            {{ $category->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
