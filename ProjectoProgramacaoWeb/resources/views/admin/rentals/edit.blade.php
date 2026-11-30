@extends('layouts.app')

@section('title', 'Forçar alteração — Aluguer #' . $rental->id_record)

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Início', 'href' => route('home')],
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Alugueres', 'href' => route('admin.rentals.index')],
        ['label' => 'Aluguer #' . $rental->id_record, 'href' => route('admin.rentals.show', $rental)],
        ['label' => 'Forçar alteração'],
    ]" />

    <div class="mx-auto max-w-2xl">
        <div class="mb-6 border-b border-stone-200 pb-4">
            <p class="text-xs font-bold uppercase tracking-widest text-status-overdue">Ação privilegiada</p>
            <h1 class="mt-1 font-display text-3xl font-bold tracking-tight text-ink">
                Forçar alteração — Aluguer #{{ $rental->id_record }}
            </h1>
        </div>

        <x-alert type="warning" :dismissible="false" class="mb-6">
            Alteração forçada: ignora as regras de estado e fica registada.
        </x-alert>

        <x-card>
            <form method="POST" action="{{ route('admin.rentals.update', $rental) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-label for="force-rental-date" :required="true">Data de início</x-label>
                        <x-input
                            id="force-rental-date"
                            name="rental_date"
                            type="date"
                            value="{{ old('rental_date', $rental->rental_date?->toDateString()) }}"
                            :has-error="$errors->has('rental_date')"
                            required
                            class="mt-1.5"
                        />
                        <x-field-error name="rental_date" />
                    </div>

                    <div>
                        <x-label for="force-max-return-date" :required="true">Data prevista de devolução</x-label>
                        <x-input
                            id="force-max-return-date"
                            name="max_return_date"
                            type="date"
                            value="{{ old('max_return_date', $rental->max_return_date?->toDateString()) }}"
                            :has-error="$errors->has('max_return_date')"
                            required
                            class="mt-1.5"
                        />
                        <x-field-error name="max_return_date" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <x-label for="force-return-date">Data efetiva de devolução</x-label>
                        <x-input
                            id="force-return-date"
                            name="return_date"
                            type="date"
                            value="{{ old('return_date', $rental->return_date?->toDateString()) }}"
                            :has-error="$errors->has('return_date')"
                            class="mt-1.5"
                        />
                        <x-field-error name="return_date" />
                    </div>

                    <div>
                        <x-label for="force-price" :required="true">Preço (€)</x-label>
                        <x-input
                            id="force-price"
                            name="price"
                            type="number"
                            step="0.01"
                            min="0"
                            value="{{ old('price', $rental->price) }}"
                            :has-error="$errors->has('price')"
                            required
                            class="mt-1.5"
                        />
                        <x-field-error name="price" />
                    </div>

                    <div>
                        <x-label for="force-status" :required="true">Estado</x-label>
                        <x-select
                            id="force-status"
                            name="order_status"
                            :has-error="$errors->has('order_status')"
                            required
                            class="mt-1.5"
                        >
                            @foreach ($statuses as $st)
                                <option value="{{ $st->value }}" @selected(old('order_status', $rental->order_status->value) === $st->value)>
                                    {{ $st->label() }}
                                </option>
                            @endforeach
                        </x-select>
                        <x-field-error name="order_status" />
                    </div>
                </div>

                <div>
                    <x-label for="force-description">Descrição / notas do contrato</x-label>
                    <x-textarea
                        id="force-description"
                        name="description"
                        rows="3"
                        :has-error="$errors->has('description')"
                        class="mt-1.5"
                    >{{ old('description', $rental->description) }}</x-textarea>
                    <x-field-error name="description" />
                </div>

                <div class="border-t border-stone-200 pt-5">
                    <x-label for="force-reason" :required="true">Motivo da alteração forçada</x-label>
                    <x-textarea
                        id="force-reason"
                        name="reason"
                        rows="3"
                        placeholder="Indique o motivo obrigatório para o registo de auditoria..."
                        :has-error="$errors->has('reason')"
                        required
                        class="mt-1.5"
                    >{{ old('reason') }}</x-textarea>
                    <x-field-error name="reason" />
                </div>

                <div class="flex items-center justify-between border-t border-stone-200 pt-5">
                    <x-button :href="route('admin.rentals.show', $rental)" variant="ghost">
                        Cancelar
                    </x-button>

                    <x-button type="submit" variant="danger" size="lg">
                        Aplicar alteração forçada
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
