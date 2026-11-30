@extends('layouts.app')

@section('title', 'Equipamentos — Inventário — Administração')

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Início', 'href' => route('home')],
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Equipamentos'],
    ]" />

    <div class="mb-6 flex flex-col items-start justify-between gap-4 border-b border-stone-200 pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Inventário</p>
            <h1 class="mt-1 font-display text-3xl font-bold tracking-tight text-ink">
                Equipamentos ({{ $equipment->total() }})
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.equipment.index') }}" class="flex gap-2">
                <x-input name="q" type="search" value="{{ $q }}" placeholder="PIN, modelo ou marca..." class="w-56" />
                <x-button type="submit" variant="secondary" size="sm">Pesquisar</x-button>
            </form>
            @can('admin.manage-inventory')
                <x-button :href="route('admin.equipment.create')" variant="primary" size="sm">+ Novo equipamento</x-button>
            @endcan
        </div>
    </div>

    @if ($equipment->isEmpty())
        <x-empty-state title="Sem equipamentos encontrados" description="Ajuste a pesquisa ou adicione uma nova unidade." />
    @else
        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">PIN</th>
                    <th class="px-4 py-3">Equipamento</th>
                    <th class="px-4 py-3">Categoria</th>
                    <th class="px-4 py-3">Armazém</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Tarifa/dia</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </x-slot:head>
            @foreach ($equipment as $unit)
                <tr class="hover:bg-accent-50">
                    <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-bold">#{{ $unit->pin }}</td>
                    <td class="px-4 py-3 font-semibold text-ink">{{ $unit->name }}</td>
                    <td class="px-4 py-3 text-xs text-ink-muted">{{ $unit->category?->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-xs text-ink-muted">{{ $unit->location?->name ?? '—' }}</td>
                    <td class="whitespace-nowrap px-4 py-3"><x-badge :status="$statuses[$unit->pin] ?? 'available'" /></td>
                    <td class="whitespace-nowrap px-4 py-3 text-right font-semibold"><x-price :amount="$unit->daily_price" /></td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            <x-button :href="route('admin.equipment.show', $unit)" variant="secondary" size="sm">Ver</x-button>
                            @can('admin.manage-inventory')
                                <x-button :href="route('admin.equipment.edit', $unit)" variant="ghost" size="sm">Editar</x-button>
                                <x-button type="button" variant="danger" size="sm" data-modal-open="del-eq-{{ $unit->pin }}">Eliminar</x-button>
                            @endcan
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        @if ($equipment->hasPages())
            <div class="mt-6">{{ $equipment->links() }}</div>
        @endif

        @can('admin.manage-inventory')
            @foreach ($equipment as $unit)
                <x-modal-confirm
                    id="del-eq-{{ $unit->pin }}"
                    title="Eliminar equipamento PIN #{{ $unit->pin }}"
                    message="Tem a certeza que pretende eliminar {{ $unit->name }}? Esta ação ficará registada."
                    :action="route('admin.equipment.destroy', $unit)"
                    method="DELETE"
                    confirm-label="Eliminar"
                />
            @endforeach
        @endcan
    @endif
@endsection
