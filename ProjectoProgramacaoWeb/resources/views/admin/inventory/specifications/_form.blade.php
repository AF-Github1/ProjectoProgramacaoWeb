@php $isEdit = isset($specification); @endphp

<div class="space-y-5">
    @if (! $isEdit)
        <div>
            <x-label for="spec-code" :required="true">Código de catálogo (único)</x-label>
            <x-input id="spec-code" name="cat_code" type="number" min="1" value="{{ old('cat_code') }}" :has-error="$errors->has('cat_code')" required class="mt-1.5 font-mono" />
            <x-field-error name="cat_code" />
        </div>
    @else
        <div>
            <x-label>Código de catálogo</x-label>
            <p class="mt-1.5 font-mono text-sm font-bold text-ink">#{{ $specification->cat_code }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-label for="spec-name" :required="true">Modelo</x-label>
            <x-input id="spec-name" name="name" type="text" value="{{ old('name', $specification->name ?? '') }}" :has-error="$errors->has('name')" required class="mt-1.5" />
            <x-field-error name="name" />
        </div>
        <div>
            <x-label for="spec-brand" :required="true">Marca</x-label>
            <x-input id="spec-brand" name="brand" type="text" value="{{ old('brand', $specification->brand ?? '') }}" :has-error="$errors->has('brand')" required class="mt-1.5" />
            <x-field-error name="brand" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <x-label for="spec-weight" :required="true">Peso (kg)</x-label>
            <x-input id="spec-weight" name="weight" type="number" step="0.01" min="0" value="{{ old('weight', $specification->weight ?? '') }}" :has-error="$errors->has('weight')" required class="mt-1.5" />
            <x-field-error name="weight" />
        </div>
        <div>
            <x-label for="spec-dim" :required="true">Dimensões</x-label>
            <x-input id="spec-dim" name="dimension" type="text" value="{{ old('dimension', $specification->dimension ?? '') }}" :has-error="$errors->has('dimension')" required class="mt-1.5" />
            <x-field-error name="dimension" />
        </div>
        <div>
            <x-label for="spec-cons" :required="true">Consumo</x-label>
            <x-input id="spec-cons" name="consumption_type" type="text" value="{{ old('consumption_type', $specification->consumption_type ?? '') }}" :has-error="$errors->has('consumption_type')" required class="mt-1.5" />
            <x-field-error name="consumption_type" />
        </div>
    </div>

    <div>
        <x-label for="spec-price" :required="true">Preço diário (€)</x-label>
        <x-input id="spec-price" name="time_price" type="number" step="0.01" min="0" value="{{ old('time_price', $specification->time_price ?? '') }}" :has-error="$errors->has('time_price')" required class="mt-1.5" />
        <x-field-error name="time_price" />
    </div>

    <div>
        <x-label for="spec-desc">Descrição</x-label>
        <x-textarea id="spec-desc" name="description" rows="3" :has-error="$errors->has('description')" class="mt-1.5">{{ old('description', $specification->description ?? '') }}</x-textarea>
        <x-field-error name="description" />
    </div>
</div>
