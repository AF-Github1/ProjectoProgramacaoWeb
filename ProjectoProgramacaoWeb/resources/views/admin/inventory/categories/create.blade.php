@extends('layouts.app')
@section('title', 'Nova categoria — Inventário')
@section('content')
    <x-breadcrumbs :items="[['label' => 'Administração', 'href' => route('admin.dashboard')], ['label' => 'Categorias', 'href' => route('admin.categories.index')], ['label' => 'Nova']]" />
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 font-display text-3xl font-bold text-ink">Nova categoria</h1>
        <x-card>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-6">
                @csrf
                @include('admin.inventory.categories._form')
                <div class="flex justify-between border-t border-stone-200 pt-5">
                    <x-button :href="route('admin.categories.index')" variant="ghost">Cancelar</x-button>
                    <x-button type="submit" variant="primary">Criar categoria</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
