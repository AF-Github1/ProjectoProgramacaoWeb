@props([
    'for' => null,
    'required' => false,
])

<label @if($for) for="{{ $for }}" @endif {{ $attributes->merge(['class' => 'block text-xs font-semibold uppercase tracking-wider text-ink']) }}>
    {{ $slot }}
    @if ($required)
        <span class="text-status-overdue" aria-hidden="true">*</span>
    @endif
</label>
