<div class="space-y-5">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-label for="sr-pin" :required="true">Equipamento</x-label>
            <x-select id="sr-pin" name="pin" :has-error="$errors->has('pin')" required class="mt-1.5">
                <option value="">— Selecione —</option>
                @foreach ($equipmentList as $unit)
                    <option value="{{ $unit->pin }}" @selected((string) old('pin', $record->pin ?? '') === (string) $unit->pin)>
                        #{{ $unit->pin }} — {{ $unit->name }}
                    </option>
                @endforeach
            </x-select>
            <x-field-error name="pin" />
        </div>

        <div>
            <x-label for="sr-status" :required="true">Tipo</x-label>
            <x-select id="sr-status" name="status" :has-error="$errors->has('status')" required class="mt-1.5">
                @foreach ($statuses as $val => $label)
                    <option value="{{ $val }}" @selected(old('status', $record->status ?? 'manutenção') === $val)>{{ $label }}</option>
                @endforeach
            </x-select>
            <x-field-error name="status" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-label for="sr-start" :required="true">Data de início</x-label>
            <x-input id="sr-start" name="start_date" type="datetime-local" value="{{ old('start_date', isset($record) ? $record->start_date?->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" :has-error="$errors->has('start_date')" required class="mt-1.5" />
            <x-field-error name="start_date" />
        </div>

        <div>
            <x-label for="sr-end">Data de fim (vazio = em curso)</x-label>
            <x-input id="sr-end" name="end_date" type="datetime-local" value="{{ old('end_date', isset($record) && $record->end_date ? $record->end_date->format('Y-m-d\TH:i') : '') }}" :has-error="$errors->has('end_date')" class="mt-1.5" />
            <x-field-error name="end_date" />
        </div>
    </div>

    <div>
        <x-label for="sr-reason">Motivo</x-label>
        <x-textarea id="sr-reason" name="reason" rows="3" :has-error="$errors->has('reason')" class="mt-1.5">{{ old('reason', $record->reason ?? '') }}</x-textarea>
        <x-field-error name="reason" />
    </div>
</div>
