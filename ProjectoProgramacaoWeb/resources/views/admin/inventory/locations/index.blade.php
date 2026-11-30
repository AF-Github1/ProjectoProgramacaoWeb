@extends('layouts.app')

@section('title', 'Locais — Inventário — Administração')

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Locais'],
    ]" />

    <div class="mb-6 flex flex-col items-start justify-between gap-4 border-b border-stone-200 pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Inventário</p>
            <h1 class="mt-1 font-display text-3xl font-bold text-ink">Locais ({{ $locations->total() }})</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.locations.index') }}" class="flex flex-wrap gap-2">
                <x-input name="q" type="search" value="{{ $q }}" placeholder="Nome ou morada..." class="w-48" />
                <x-select name="type" class="w-40">
                    <option value="">Todos os tipos</option>
                    <option value="warehouse" @selected($type === 'warehouse')>Armazém</option>
                    <option value="technician" @selected($type === 'technician')>Base técnica</option>
                    <option value="worksite" @selected($type === 'worksite')>Obra (cliente)</option>
                </x-select>
                <x-button type="submit" variant="secondary" size="sm">Filtrar</x-button>
            </form>
            @can('admin.manage-inventory')
                <x-button :href="route('admin.locations.create')" variant="primary" size="sm">+ Novo local</x-button>
            @endcan
        </div>
    </div>

    @if ($locations->isEmpty())
        <x-empty-state title="Sem locais encontrados" />
    @else
        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">Nome / Morada</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3">Associação</th>
                    <th class="px-4 py-3 text-right">Equipamentos</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </x-slot:head>
            @foreach ($locations as $loc)
                <tr class="hover:bg-accent-50">
                    <td class="px-4 py-3">
                        <p class="font-semibold text-ink">{{ $loc->name ?? '—' }}</p>
                        <p class="text-xs text-ink-muted">{{ $loc->address }}</p>
                    </td>
                    <td class="px-4 py-3 text-xs font-semibold uppercase">{{ $loc->type }}</td>
                    <td class="px-4 py-3 text-xs text-ink-muted">
                        @if ($loc->technician)
                            Técnico: {{ $loc->technician->name }}
                        @elseif ($loc->owner)
                            Cliente: {{ $loc->owner->name }}
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right font-semibold">{{ $loc->equipment_count }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            <x-button :href="route('admin.locations.show', $loc)" variant="secondary" size="sm">Ver</x-button>
                            @if ($loc->type !== 'worksite')
                                @can('admin.manage-inventory')
                                    <x-button :href="route('admin.locations.edit', $loc)" variant="ghost" size="sm">Editar</x-button>
                                    <x-button type="button" variant="danger" size="sm" data-modal-open="del-loc-{{ $loc->id_location }}">Eliminar</x-button>
                                @endcan
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        @if ($locations->hasPages())
            <div class="mt-6">{{ $locations->links() }}</div>
        @endif

        @can('admin.manage-inventory')
            @foreach ($locations->where('type', '!=', 'worksite') as $loc)
                <x-modal-confirm
                    id="del-loc-{{ $loc->id_location }}"
                    title="Eliminar local {{ $loc->name }}"
                    message="Tem a certeza que pretende eliminar este local?"
                    :action="route('admin.locations.destroy', $loc)"
                    method="DELETE"
                    confirm-label="Eliminar"
                />
            @endforeach
        @endcan
    @endif
@endsection
