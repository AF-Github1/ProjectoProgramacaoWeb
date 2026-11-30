@extends('layouts.app')

@section('title', 'Editar equipamento PIN #' . $equipment->pin)

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Equipamentos', 'href' => route('admin.equipment.index')],
        ['label' => 'PIN #' . $equipment->pin],
    ]" />

    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 font-display text-3xl font-bold text-ink">Editar equipamento PIN #{{ $equipment->pin }}</h1>
        <x-card>
            <form method="POST" action="{{ route('admin.equipment.update', $equipment) }}" class="space-y-6">
                @csrf
                @method('PUT')
                @include('admin.inventory.equipment._form')
                <div class="flex justify-between border-t border-stone-200 pt-5">
                    <x-button :href="route('admin.equipment.index')" variant="ghost">Cancelar</x-button>
                    <x-button type="submit" variant="primary">Guardar alterações</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
