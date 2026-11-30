@php
    $holderValue = old('card_holder', $defaultHolder ?? auth('client')->user()?->name ?? '');
    $numberValue = old('card_number', '4242 4242 4242 4242');
    $expiryValue = old('card_expiry', $defaultExpiry ?? now()->addYears(2)->format('m/y'));
    $cvcValue = old('card_cvc', '123');
@endphp

<div class="space-y-4">
    <div>
        <x-label for="card-holder" :required="true">Titular do cartão</x-label>
        <x-input
            id="card-holder"
            name="card_holder"
            type="text"
            value="{{ $holderValue }}"
            :has-error="$errors->has('card_holder')"
            required
            autocomplete="cc-name"
            class="mt-1.5"
        />
        <x-field-error name="card_holder" />
    </div>

    <div>
        <x-label for="card-number" :required="true">Número do cartão (fictício)</x-label>
        <x-input
            id="card-number"
            name="card_number"
            type="text"
            inputmode="numeric"
            value="{{ $numberValue }}"
            placeholder="4242 4242 4242 4242"
            :has-error="$errors->has('card_number')"
            required
            class="mt-1.5 font-mono"
        />
        <x-field-error name="card_number" />
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-label for="card-expiry" :required="true">Validade (MM/AA)</x-label>
            <x-input
                id="card-expiry"
                name="card_expiry"
                type="text"
                value="{{ $expiryValue }}"
                placeholder="11/28"
                :has-error="$errors->has('card_expiry')"
                required
                class="mt-1.5 font-mono"
            />
            <x-field-error name="card_expiry" />
        </div>

        <div>
            <x-label for="card-cvc" :required="true">CVC (3 dígitos)</x-label>
            <x-input
                id="card-cvc"
                name="card_cvc"
                type="text"
                inputmode="numeric"
                value="{{ $cvcValue }}"
                placeholder="123"
                :has-error="$errors->has('card_cvc')"
                required
                class="mt-1.5 font-mono"
            />
            <x-field-error name="card_cvc" />
        </div>
    </div>
</div>
