@extends('layouts.app')

@section('title', $equipment->name . ' — Equipamentos — Administração')

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Equipamentos', 'href' => route('admin.equipment.index')],
        ['label' => 'PIN #' . $equipment->pin],
    ]" />

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-stone-200 pb-5">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="font-display text-3xl font-bold text-ink">{{ $equipment->name }}</h1>
                <x-badge :status="$currentStatus" />
            </div>
            <p class="mt-1 text-sm text-ink-muted">
                PIN <span class="font-mono font-semibold text-ink">#{{ $equipment->pin }}</span>
                · {{ $equipment->category?->name }}
                · {{ $equipment->location?->name ?? '—' }}
            </p>
        </div>

        <div class="flex gap-2">
            @if (! $equipment->trashed())
                <a href="{{ route('catalog.show', $equipment) }}" class="btn btn-ghost btn-sm">Ver no catálogo</a>
                @can('admin.manage-inventory')
                    <a href="{{ route('admin.equipment.edit', $equipment) }}" class="btn btn-primary btn-sm">Editar</a>
                @endcan
            @endif
            @can('admin.purge-equipment')
                <button type="button" data-modal-open="purge-eq-show-{{ $equipment->pin }}" class="btn btn-danger btn-sm">
                    Purgar permanentemente
                </button>
            @endcan
        </div>
    </div>

    <div class="space-y-8">
        <x-card>
            <x-slot:header>
                <h2 class="font-display text-lg font-bold text-ink">Dados da unidade</h2>
            </x-slot:header>
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-3">
                <div><dt class="text-ink-muted">Especificação</dt><dd class="font-semibold">#{{ $equipment->cat_code }} — {{ $equipment->specification?->name }}</dd></div>
                <div><dt class="text-ink-muted">Tarifa diária</dt><dd class="font-semibold"><x-price :amount="$equipment->daily_price" /></dd></div>
                <div><dt class="text-ink-muted">Data de aquisição</dt><dd class="font-semibold">{{ $equipment->acquired_date?->format('d/m/Y') ?? '—' }}</dd></div>
            </dl>
        </x-card>

        @include('partials.equipment-history')
    </div>

    @can('admin.purge-equipment')
        <x-modal-confirm
            id="purge-eq-show-{{ $equipment->pin }}"
            title="Purgar permanentemente PIN #{{ $equipment->pin }}"
            message="ATENÇÃO: Esta ação remove definitivamente {{ $equipment->name }} e elimina todas as suas associações históricas de alugueres e registos de estado. Não pode ser desfeita."
            :action="route('admin.equipment.purge', $equipment)"
            method="DELETE"
            confirm-label="Purgar permanentemente"
        />
    @endcan
@endsection
