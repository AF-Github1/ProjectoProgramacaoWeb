@extends('layouts.app')

@section('title', 'Pedidos — Administração — Alugueres Construção Civil Lda.')

@section('content')
    <x-breadcrumbs :items="[
        ['label' => 'Início', 'href' => route('home')],
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Pedidos'],
    ]" />

    <div class="mb-6 flex flex-col items-start justify-between gap-4 border-b border-stone-200 pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Fila de pedidos</p>
            <h1 class="mt-1 font-display text-3xl font-bold tracking-tight text-ink">
                Suporte técnico &amp; prolongamentos ({{ $orders->total() }})
            </h1>
        </div>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-end gap-2">
            <div>
                <x-label for="order-type">Tipo</x-label>
                <x-select id="order-type" name="type" class="mt-1 w-40">
                    <option value="">Todos</option>
                    <option value="support" @selected($filters['type'] === 'support')>Assistência</option>
                    <option value="extension" @selected($filters['type'] === 'extension')>Prolongamento</option>
                </x-select>
            </div>

            <div>
                <x-label for="order-status">Estado</x-label>
                <x-select id="order-status" name="status" class="mt-1 w-40">
                    <option value="">Todos</option>
                    <option value="pending" @selected($filters['status'] === 'pending')>Pendente</option>
                    <option value="approved" @selected($filters['status'] === 'approved')>Aprovado</option>
                    <option value="completed" @selected($filters['status'] === 'completed')>Concluído</option>
                    <option value="rejected" @selected($filters['status'] === 'rejected')>Rejeitado</option>
                </x-select>
            </div>

            <x-button type="submit" variant="primary" size="sm">Filtrar</x-button>
            <x-button :href="route('admin.orders.index')" variant="ghost" size="sm">Limpar</x-button>
        </form>
    </div>

    @if ($orders->isEmpty())
        <x-empty-state
            title="Sem pedidos encontrados"
            description="Não existem pedidos de suporte ou prolongamento para os filtros selecionados."
        />
    @else
        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3">Cliente</th>
                    <th class="px-4 py-3">Aluguer</th>
                    <th class="px-4 py-3">Técnicos</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Valor</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </x-slot:head>

            @foreach ($orders as $order)
                <tr class="hover:bg-accent-50">
                    <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-bold">#{{ $order->id }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-xs font-semibold">
                        {{ $order->type === 'extension' ? 'Prolongamento' : 'Assistência' }}
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if ($order->client)
                            <a href="{{ route('admin.clients.show', $order->client) }}" class="font-semibold text-brand-700 hover:underline">
                                {{ $order->client->name }}
                            </a>
                        @else
                            —
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">
                        @if ($order->rental)
                            <a href="{{ route('admin.rentals.show', $order->rental) }}" class="text-brand-700 hover:underline">
                                #{{ $order->id_record }}
                            </a>
                        @else
                            #{{ $order->id_record }}
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-ink-muted">
                        {{ $order->technicians->isNotEmpty() ? $order->technicians->pluck('name')->implode(', ') : '—' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3"><x-badge :status="$order->status" /></td>
                    <td class="whitespace-nowrap px-4 py-3 text-right font-semibold">
                        @if ($order->type === 'support' && (float) $order->price <= 0.0)
                            <span class="text-status-returned">Incluído</span>
                        @else
                            <x-price :amount="$order->price" />
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <x-button :href="route('admin.orders.show', $order)" variant="secondary" size="sm">Gerir</x-button>
                    </td>
                </tr>
            @endforeach
        </x-table>

        @if ($orders->hasPages())
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    @endif
@endsection
