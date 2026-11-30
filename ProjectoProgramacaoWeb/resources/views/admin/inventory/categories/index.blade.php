@extends('layouts.app')

@section('title', 'Categorias — Inventário — Administração')

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Categorias'],
    ]" />

    <div class="mb-6 flex flex-col items-start justify-between gap-4 border-b border-stone-200 pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Inventário</p>
            <h1 class="mt-1 font-display text-3xl font-bold text-ink">Categorias ({{ $categories->total() }})</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="flex gap-2">
                <x-input name="q" type="search" value="{{ $q }}" placeholder="Nome da categoria..." class="w-56" />
                <x-button type="submit" variant="secondary" size="sm">Pesquisar</x-button>
            </form>
            @can('admin.manage-inventory')
                <x-button :href="route('admin.categories.create')" variant="primary" size="sm">+ Nova categoria</x-button>
            @endcan
        </div>
    </div>

    @if ($categories->isEmpty())
        <x-empty-state title="Sem categorias encontradas" />
    @else
        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Descrição</th>
                    <th class="px-4 py-3 text-right">Equipamentos</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </x-slot:head>
            @foreach ($categories as $category)
                <tr class="hover:bg-accent-50">
                    <td class="px-4 py-3 font-mono text-xs font-bold">#{{ $category->id_category }}</td>
                    <td class="px-4 py-3 font-semibold text-ink">{{ $category->name }}</td>
                    <td class="px-4 py-3 text-xs text-ink-muted">{{ $category->description ?? '—' }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ $category->equipment_count }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            <x-button :href="route('admin.categories.show', $category)" variant="secondary" size="sm">Ver</x-button>
                            @can('admin.manage-inventory')
                                <x-button :href="route('admin.categories.edit', $category)" variant="ghost" size="sm">Editar</x-button>
                                <x-button type="button" variant="danger" size="sm" data-modal-open="del-cat-{{ $category->id_category }}">Eliminar</x-button>
                            @endcan
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        @if ($categories->hasPages())
            <div class="mt-6">{{ $categories->links() }}</div>
        @endif

        @can('admin.manage-inventory')
            @foreach ($categories as $category)
                <x-modal-confirm
                    id="del-cat-{{ $category->id_category }}"
                    title="Eliminar categoria {{ $category->name }}"
                    message="Tem a certeza que pretende eliminar esta categoria?"
                    :action="route('admin.categories.destroy', $category)"
                    method="DELETE"
                    confirm-label="Eliminar"
                />
            @endforeach
        @endcan
    @endif
@endsection
