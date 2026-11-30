@extends('layouts.app')

@section('title', 'Especificações — Inventário — Administração')

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Especificações'],
    ]" />

    <div class="mb-6 flex flex-col items-start justify-between gap-4 border-b border-stone-200 pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Inventário</p>
            <h1 class="mt-1 font-display text-3xl font-bold text-ink">Especificações ({{ $specifications->total() }})</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.specifications.index') }}" class="flex gap-2">
                <x-input name="q" type="search" value="{{ $q }}" placeholder="Código, modelo ou marca..." class="w-56" />
                <x-button type="submit" variant="secondary" size="sm">Pesquisar</x-button>
            </form>
            @can('admin.manage-inventory')
                <x-button :href="route('admin.specifications.create')" variant="primary" size="sm">+ Nova especificação</x-button>
            @endcan
        </div>
    </div>

    @if ($specifications->isEmpty())
        <x-empty-state title="Sem especificações encontradas" />
    @else
        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">Código</th>
                    <th class="px-4 py-3">Modelo / Marca</th>
                    <th class="px-4 py-3">Consumo</th>
                    <th class="px-4 py-3 text-right">Unidades</th>
                    <th class="px-4 py-3 text-right">Tarifa/dia</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </x-slot:head>
            @foreach ($specifications as $spec)
                <tr class="hover:bg-accent-50">
                    <td class="px-4 py-3 font-mono text-xs font-bold">#{{ $spec->cat_code }}</td>
                    <td class="px-4 py-3 font-semibold text-ink">{{ $spec->name }} <span class="font-normal text-ink-muted">· {{ $spec->brand }}</span></td>
                    <td class="px-4 py-3 text-xs text-ink-muted">{{ $spec->consumption_type }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ $spec->equipment_count }}</td>
                    <td class="px-4 py-3 text-right font-semibold"><x-price :amount="$spec->time_price" /></td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            <x-button :href="route('admin.specifications.show', $spec)" variant="secondary" size="sm">Ver</x-button>
                            @can('admin.manage-inventory')
                                <x-button :href="route('admin.specifications.edit', $spec)" variant="ghost" size="sm">Editar</x-button>
                                <x-button type="button" variant="danger" size="sm" data-modal-open="del-spec-{{ $spec->cat_code }}">Eliminar</x-button>
                            @endcan
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        @if ($specifications->hasPages())
            <div class="mt-6">{{ $specifications->links() }}</div>
        @endif

        @can('admin.manage-inventory')
            @foreach ($specifications as $spec)
                <x-modal-confirm
                    id="del-spec-{{ $spec->cat_code }}"
                    title="Eliminar especificação #{{ $spec->cat_code }}"
                    message="Tem a certeza que pretende eliminar {{ $spec->name }} ({{ $spec->brand }})?"
                    :action="route('admin.specifications.destroy', $spec)"
                    method="DELETE"
                    confirm-label="Eliminar"
                />
            @endforeach
        @endcan
    @endif
@endsection
