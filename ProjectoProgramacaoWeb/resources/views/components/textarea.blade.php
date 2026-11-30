@props([
    'disabled' => false,
    'hasError' => false,
    'rows' => 3,
])

<textarea
    rows="{{ $rows }}"
    @disabled($disabled)
    {{ $attributes->merge(['class' => 'input ' . ($hasError ? 'border-status-overdue focus:border-status-overdue focus:ring-status-overdue' : '')]) }}
>{{ $slot }}</textarea>
