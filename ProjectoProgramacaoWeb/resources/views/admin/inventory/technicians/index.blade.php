@extends('layouts.app')

@section('title', 'Técnicos — Inventário — Administração')

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Técnicos'],
    ]" />

    <div class="mb-6 flex flex-col items-start justify-between gap-4 border-b border-stone-200 pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Inventário</p>
            <h1 class="mt-1 font-display text-3xl font-bold text-ink">Técnicos ({{ $technicians->total() }})</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.technicians.index') }}" class="flex gap-2">
                <x-input name="q" type="search" value="{{ $q }}" placeholder="Nome ou telefone..." class="w-56" />
                <x-button type="submit" variant="secondary" size="sm">Pesquisar</x-button>
            </form>
            @can('admin.manage-inventory')
                <x-button :href="route('admin.technicians.create')" variant="primary" size="sm">+ Novo técnico</x-button>
            @endcan
        </div>
    </div>

    @if ($technicians->isEmpty())
        <x-empty-state title="Sem técnicos encontrados" />
    @else
        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Telefone</th>
                    <th class="px-4 py-3">Base</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Pedidos</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </x-slot:head>
            @foreach ($technicians as $tech)
                <tr class="hover:bg-accent-50">
                    <td class="px-4 py-3 font-semibold text-ink">{{ $tech->name }}</td>
                    <td class="px-4 py-3 text-xs text-ink-muted">{{ $tech->phone }}</td>
                    <td class="px-4 py-3 text-xs text-ink-muted">{{ $tech->baseLocation?->address ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <x-badge :status="$tech->status === 1 ? 'available' : 'unavailable'" :label="$tech->status === 1 ? 'Disponível' : 'Indisponível'" />
                    </td>
                    <td class="px-4 py-3 text-right font-semibold">{{ $tech->orders_count }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            <x-button :href="route('admin.technicians.show', $tech)" variant="secondary" size="sm">Ver</x-button>
                            @can('admin.manage-inventory')
                                <x-button :href="route('admin.technicians.edit', $tech)" variant="ghost" size="sm">Editar</x-button>
                                <x-button type="button" variant="danger" size="sm" data-modal-open="del-tech-{{ $tech->id_technician }}">Eliminar</x-button>
                            @endcan
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        @if ($technicians->hasPages())
            <div class="mt-6">{{ $technicians->links() }}</div>
        @endif

        @can('admin.manage-inventory')
            @foreach ($technicians as $tech)
                <x-modal-confirm
                    id="del-tech-{{ $tech->id_technician }}"
                    title="Eliminar técnico {{ $tech->name }}"
                    message="Tem a certeza que pretende eliminar este técnico e a sua base?"
                    :action="route('admin.technicians.destroy', $tech)"
                    method="DELETE"
                    confirm-label="Eliminar"
                />
            @endforeach
        @endcan
    @endif
@endsection
