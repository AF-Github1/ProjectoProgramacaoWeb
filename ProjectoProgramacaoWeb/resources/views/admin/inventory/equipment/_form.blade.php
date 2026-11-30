@php
    $isEdit = isset($equipment);
@endphp

<div class="space-y-5">
    @if (! $isEdit)
        <div>
            <x-label for="eq-pin" :required="true">PIN (identificador único)</x-label>
            <x-input id="eq-pin" name="pin" type="number" min="1" value="{{ old('pin') }}" :has-error="$errors->has('pin')" required class="mt-1.5 font-mono" />
            <x-field-error name="pin" />
        </div>
    @else
        <div>
            <x-label>PIN</x-label>
            <p class="mt-1.5 font-mono text-sm font-bold text-ink">#{{ $equipment->pin }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-label for="eq-spec" :required="true">Especificação (modelo)</x-label>
            <x-select id="eq-spec" name="cat_code" :has-error="$errors->has('cat_code')" required class="mt-1.5">
                <option value="">— Selecione —</option>
                @foreach ($specifications as $spec)
                    <option value="{{ $spec->cat_code }}" @selected((string) old('cat_code', $equipment->cat_code ?? '') === (string) $spec->cat_code)>
                        #{{ $spec->cat_code }} — {{ $spec->name }} ({{ $spec->brand }})
                    </option>
                @endforeach
            </x-select>
            <x-field-error name="cat_code" />
        </div>

        <div>
            <x-label for="eq-cat" :required="true">Categoria</x-label>
            <x-select id="eq-cat" name="id_category" :has-error="$errors->has('id_category')" required class="mt-1.5">
                <option value="">— Selecione —</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id_category }}" @selected((string) old('id_category', $equipment->id_category ?? '') === (string) $cat->id_category)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </x-select>
            <x-field-error name="id_category" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-label for="eq-loc" :required="true">Armazém</x-label>
            <x-select id="eq-loc" name="id_location" :has-error="$errors->has('id_location')" required class="mt-1.5">
                <option value="">— Selecione —</option>
                @foreach ($warehouses as $wh)
                    <option value="{{ $wh->id_location }}" @selected((string) old('id_location', $equipment->id_location ?? '') === (string) $wh->id_location)>
                        {{ $wh->name ?? $wh->address }}
                    </option>
                @endforeach
            </x-select>
            <x-field-error name="id_location" />
        </div>

        <div>
            <x-label for="eq-acquired" :required="true">Data de aquisição</x-label>
            <x-input id="eq-acquired" name="acquired_date" type="date" value="{{ old('acquired_date', isset($equipment) ? $equipment->acquired_date?->toDateString() : today()->toDateString()) }}" :has-error="$errors->has('acquired_date')" required class="mt-1.5" />
            <x-field-error name="acquired_date" />
        </div>
    </div>

    <div>
        <x-label for="eq-desc">Descrição (opcional)</x-label>
        <x-textarea id="eq-desc" name="description" rows="3" :has-error="$errors->has('description')" class="mt-1.5">{{ old('description', $equipment->description ?? '') }}</x-textarea>
        <x-field-error name="description" />
    </div>
</div>
