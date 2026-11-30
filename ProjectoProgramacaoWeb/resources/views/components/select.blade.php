@props([
    'disabled' => false,
    'hasError' => false,
])

<select
    @disabled($disabled)
    {{ $attributes->merge(['class' => 'input ' . ($hasError ? 'border-status-overdue focus:border-status-overdue focus:ring-status-overdue' : '')]) }}
>
    {{ $slot }}
</select>
