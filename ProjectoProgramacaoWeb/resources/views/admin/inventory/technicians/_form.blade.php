@php $base = $technician->baseLocation ?? null; @endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="sm:col-span-2">
            <x-label for="tech-name" :required="true">Nome</x-label>
            <x-input id="tech-name" name="name" type="text" value="{{ old('name', $technician->name ?? '') }}" :has-error="$errors->has('name')" required class="mt-1.5" />
            <x-field-error name="name" />
        </div>
        <div>
            <x-label for="tech-status" :required="true">Estado</x-label>
            <x-select id="tech-status" name="status" :has-error="$errors->has('status')" required class="mt-1.5">
                <option value="1" @selected((int) old('status', $technician->status ?? 1) === 1)>Disponível</option>
                <option value="0" @selected((int) old('status', $technician->status ?? 1) === 0)>Indisponível</option>
            </x-select>
            <x-field-error name="status" />
        </div>
    </div>

    <div>
        <x-label for="tech-phone" :required="true">Telefone</x-label>
        <x-input id="tech-phone" name="phone" type="text" value="{{ old('phone', $technician->phone ?? '') }}" :has-error="$errors->has('phone')" required class="mt-1.5" />
        <x-field-error name="phone" />
    </div>

    <div class="space-y-4 border-t border-stone-200 pt-5">
        <h2 class="font-display text-sm font-bold uppercase tracking-wider text-ink">Base técnica</h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-label for="tech-base-name">Nome da base</x-label>
                <x-input id="tech-base-name" name="base_name" type="text" value="{{ old('base_name', $base->name ?? '') }}" class="mt-1.5" />
            </div>
            <div>
                <x-label for="tech-base-cp">Código postal</x-label>
                <x-input id="tech-base-cp" name="base_postal_code" type="text" value="{{ old('base_postal_code', $base->postal_code ?? '') }}" class="mt-1.5" />
            </div>
        </div>

        <div>
            <x-label for="tech-base-addr" :required="true">Morada da base</x-label>
            <x-input id="tech-base-addr" name="base_address" type="text" value="{{ old('base_address', $base->address ?? '') }}" :has-error="$errors->has('base_address')" required class="mt-1.5" />
            <x-field-error name="base_address" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <x-label for="tech-mun">Concelho (define GPS)</x-label>
                <x-select id="tech-mun" name="municipality" class="mt-1.5">
                    <option value="">— Usar coordenadas —</option>
                    @foreach ($municipalities as $mun)
                        <option value="{{ $mun }}" @selected(old('municipality') === $mun)>{{ $mun }}</option>
                    @endforeach
                </x-select>
            </div>
            <div>
                <x-label for="tech-lat">Latitude</x-label>
                <x-input id="tech-lat" name="latitude" type="number" step="0.0000001" value="{{ old('latitude', $base->latitude ?? '37.7412') }}" :has-error="$errors->has('latitude')" class="mt-1.5 font-mono" />
                <x-field-error name="latitude" />
            </div>
            <div>
                <x-label for="tech-lng">Longitude</x-label>
                <x-input id="tech-lng" name="longitude" type="number" step="0.0000001" value="{{ old('longitude', $base->longitude ?? '-25.6756') }}" :has-error="$errors->has('longitude')" class="mt-1.5 font-mono" />
                <x-field-error name="longitude" />
            </div>
        </div>
    </div>
</div>
