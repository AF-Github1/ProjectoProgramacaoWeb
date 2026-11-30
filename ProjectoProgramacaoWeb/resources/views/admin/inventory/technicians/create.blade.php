@extends('layouts.app')
@section('title', 'Novo técnico — Inventário')
@section('content')
    <x-breadcrumbs :items="[['label' => 'Administração', 'href' => route('admin.dashboard')], ['label' => 'Técnicos', 'href' => route('admin.technicians.index')], ['label' => 'Novo']]" />
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 font-display text-3xl font-bold text-ink">Novo técnico</h1>
        <x-card>
            <form method="POST" action="{{ route('admin.technicians.store') }}" class="space-y-6">
                @csrf
                @include('admin.inventory.technicians._form')
                <div class="flex justify-between border-t border-stone-200 pt-5">
                    <x-button :href="route('admin.technicians.index')" variant="ghost">Cancelar</x-button>
                    <x-button type="submit" variant="primary">Criar técnico</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
