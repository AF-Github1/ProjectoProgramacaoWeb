@props(['name'])

@error($name)
    <p {{ $attributes->merge(['class' => 'mt-1 text-xs font-medium text-status-overdue']) }}>
        {{ $message }}
    </p>
@enderror
