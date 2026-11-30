@extends('layouts.app')

@section('title', 'Nova obra — Alugueres Construção Civil Lda.')

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Início', 'href' => route('home')],
        ['label' => 'As minhas obras', 'href' => route('client.worksites.index')],
        ['label' => 'Nova obra'],
    ]" />

    <div class="mx-auto max-w-2xl">
        <div class="mb-6 border-b border-stone-200 pb-4">
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Locais de entrega</p>
            <h1 class="mt-1 font-display text-3xl font-bold tracking-tight text-ink">
                Adicionar nova obra
            </h1>
        </div>

        <x-card>
            <form method="POST" action="{{ route('client.worksites.store') }}" class="space-y-5">
                @csrf

                <div>
                    <x-label for="worksite-name" :required="true">Nome da obra</x-label>
                    <x-input
                        id="worksite-name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        placeholder="Ex.: Obra Loteamento São Gonçalo"
                        :has-error="$errors->has('name')"
                        required
                        class="mt-1.5"
                    />
                    <x-field-error name="name" />
                </div>

                <div>
                    <x-label for="worksite-address" :required="true">Morada</x-label>
                    <x-input
                        id="worksite-address"
                        name="address"
                        type="text"
                        value="{{ old('address') }}"
                        placeholder="Rua, número ou zona"
                        :has-error="$errors->has('address')"
                        required
                        class="mt-1.5"
                    />
                    <x-field-error name="address" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-label for="worksite-postal-code">Código postal</x-label>
                        <x-input
                            id="worksite-postal-code"
                            name="postal_code"
                            type="text"
                            value="{{ old('postal_code') }}"
                            placeholder="9500-000"
                            :has-error="$errors->has('postal_code')"
                            class="mt-1.5"
                        />
                        <x-field-error name="postal_code" />
                    </div>

                    <div>
                        <x-label for="worksite-municipality" :required="true">Concelho</x-label>
                        <x-select
                            id="worksite-municipality"
                            name="municipality"
                            :has-error="$errors->has('municipality')"
                            required
                            class="mt-1.5"
                        >
                            <option value="">— Selecione o concelho —</option>
                            @foreach ($municipalities as $municipality)
                                <option value="{{ $municipality }}" @selected(old('municipality') === $municipality)>
                                    {{ $municipality }}
                                </option>
                            @endforeach
                        </x-select>
                        <x-field-error name="municipality" />
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-stone-200 pt-5">
                    <x-button :href="route('client.worksites.index')" variant="ghost">
                        Cancelar
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Guardar obra
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
