@props([
    'id',
    'title' => 'Confirmar ação',
    'message' => 'Tem a certeza que pretende continuar? Esta ação poderá não ser reversível.',
    'action',
    'method' => 'DELETE',
    'confirmLabel' => 'Confirmar',
    'cancelLabel' => 'Cancelar',
])

<div
    id="{{ $id }}"
    data-modal
    aria-hidden="true"
    class="fixed inset-0 z-50 hidden flex items-center justify-center bg-secondary/70 p-4"
>
    <div class="w-full max-w-md border border-stone-300 bg-surface p-6 shadow-xl">
        <div class="flex items-start justify-between gap-4 border-b border-stone-200 pb-3">
            <h3 class="font-display text-lg font-bold text-ink">{{ $title }}</h3>
            <button type="button" data-modal-close class="text-sm font-bold text-ink-muted hover:text-ink" aria-label="Fechar">✕</button>
        </div>

        <p class="mt-4 text-sm text-ink-muted">{{ $message }}</p>

        <div class="mt-6 flex items-center justify-end gap-3">
            <x-button variant="ghost" data-modal-close>{{ $cancelLabel }}</x-button>

            <form method="POST" action="{{ $action }}">
                @csrf
                @if (strtoupper($method) !== 'POST')
                    @method($method)
                @endif
                <x-button type="submit" variant="danger">{{ $confirmLabel }}</x-button>
            </form>
        </div>
    </div>
</div>
