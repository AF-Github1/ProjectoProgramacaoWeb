@extends('layouts.app')
@section('title', 'Editar indisponibilidade #' . $record->id_status_record)
@section('content')
    <x-breadcrumbs :items="[['label' => 'Administração', 'href' => route('admin.dashboard')], ['label' => 'Indisponibilidades', 'href' => route('admin.status-records.index')], ['label' => '#' . $record->id_status_record]]" />
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 font-display text-3xl font-bold text-ink">Editar indisponibilidade #{{ $record->id_status_record }}</h1>
        <x-card>
            <form method="POST" action="{{ route('admin.status-records.update', $record) }}" class="space-y-6">
                @csrf
                @method('PUT')
                @include('admin.inventory.status-records._form')
                <div class="flex justify-between border-t border-stone-200 pt-5">
                    <x-button :href="route('admin.status-records.index')" variant="ghost">Cancelar</x-button>
                    <x-button type="submit" variant="primary">Guardar alterações</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
