<div class="space-y-5">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-label for="loc-name" :required="true">Nome</x-label>
            <x-input id="loc-name" name="name" type="text" value="{{ old('name', $location->name ?? '') }}" :has-error="$errors->has('name')" required class="mt-1.5" />
            <x-field-error name="name" />
        </div>
        <div>
            <x-label for="loc-type" :required="true">Tipo</x-label>
            <x-select id="loc-type" name="type" :has-error="$errors->has('type')" required class="mt-1.5">
                <option value="warehouse" @selected(old('type', $location->type ?? 'warehouse') === 'warehouse')>Armazém</option>
                <option value="technician" @selected(old('type', $location->type ?? '') === 'technician')>Base de técnico</option>
            </x-select>
            <x-field-error name="type" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="sm:col-span-2">
            <x-label for="loc-address" :required="true">Morada</x-label>
            <x-input id="loc-address" name="address" type="text" value="{{ old('address', $location->address ?? '') }}" :has-error="$errors->has('address')" required class="mt-1.5" />
            <x-field-error name="address" />
        </div>
        <div>
            <x-label for="loc-cp">Código postal</x-label>
            <x-input id="loc-cp" name="postal_code" type="text" value="{{ old('postal_code', $location->postal_code ?? '') }}" :has-error="$errors->has('postal_code')" class="mt-1.5" />
            <x-field-error name="postal_code" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-label for="loc-lat" :required="true">Latitude</x-label>
            <x-input id="loc-lat" name="latitude" type="number" step="0.0000001" value="{{ old('latitude', $location->latitude ?? '37.7412') }}" :has-error="$errors->has('latitude')" required class="mt-1.5 font-mono" />
            <x-field-error name="latitude" />
        </div>
        <div>
            <x-label for="loc-lng" :required="true">Longitude</x-label>
            <x-input id="loc-lng" name="longitude" type="number" step="0.0000001" value="{{ old('longitude', $location->longitude ?? '-25.6756') }}" :has-error="$errors->has('longitude')" required class="mt-1.5 font-mono" />
            <x-field-error name="longitude" />
        </div>
    </div>

    <div>
        <x-label for="loc-tech">Técnico associado (apenas se tipo = base de técnico)</x-label>
        <x-select id="loc-tech" name="id_technician" :has-error="$errors->has('id_technician')" class="mt-1.5">
            <option value="">— Nenhum —</option>
            @foreach ($technicians as $tech)
                <option value="{{ $tech->id_technician }}" @selected((string) old('id_technician', $location->id_technician ?? '') === (string) $tech->id_technician)>
                    {{ $tech->name }} ({{ $tech->phone }})
                </option>
            @endforeach
        </x-select>
        <x-field-error name="id_technician" />
    </div>
</div>
