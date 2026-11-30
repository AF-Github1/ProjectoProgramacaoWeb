@extends('layouts.app')

@section('title', 'Painel de administração — Alugueres Construção Civil Lda.')

@section('content')
    @php
        $fmtMoney = fn (float $v): string => number_format($v, 2, ',', '.') . ' €';
        $nextDir = fn (string $col): string => ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
    @endphp

    <x-breadcrumbs :items="[
        ['label' => 'Início', 'href' => route('home')],
        ['label' => 'Painel de administração'],
    ]" />

    <div class="mb-6 flex flex-col items-start justify-between gap-4 border-b border-stone-200 pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Gestão operacional</p>
            <h1 class="mt-1 font-display text-3xl font-bold tracking-tight text-ink">
                Painel de administração
            </h1>
        </div>

        <div class="flex flex-wrap gap-2">
            <x-button :href="route('admin.clients.index')" variant="secondary" size="sm">Clientes</x-button>
            <x-button :href="route('admin.rentals.index')" variant="secondary" size="sm">Alugueres</x-button>
            <x-button :href="route('admin.orders.index')" variant="ghost" size="sm">Pedidos</x-button>
        </div>
    </div>

    {{-- Fleet & Operational Stat Cards --}}
    <section aria-label="Indicadores globais" class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
        <x-stat-card label="Frota total" :value="(string) $fleet['total']" subtitle="Equipamentos registados" />
        <x-stat-card label="Disponíveis hoje" :value="(string) $fleet['available']" subtitle="Prontos a alugar" />
        <x-stat-card label="Alugados hoje" :value="(string) $fleet['rented']" subtitle="Em utilização ou reserva" />
        <x-stat-card label="Em manutenção" :value="(string) $fleet['maintenance']" subtitle="Indisponibilidade registada" />
        <x-stat-card label="Alugueres ativos" :value="(string) $counts['active']" subtitle="Em curso" />

        <div class="card border-t-4 {{ $counts['overdue'] > 0 ? 'border-t-status-overdue' : 'border-t-brand-500' }} p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Em atraso</p>
            <p class="mt-2 font-display text-2xl font-bold {{ $counts['overdue'] > 0 ? 'text-status-overdue' : 'text-ink' }}">
                {{ $counts['overdue'] }}
            </p>
            <a href="{{ route('admin.rentals.index', ['overdue' => 1]) }}" class="mt-1 inline-block text-xs font-semibold text-brand-700 hover:underline">
                Ver atrasos →
            </a>
        </div>

        <x-stat-card label="Pagamentos pendentes" :value="(string) $counts['pending_payment']" subtitle="Aguardam pagamento" />
        <x-stat-card label="Suporte em aberto" :value="(string) $counts['open_support']" subtitle="Pedidos ativos/pendentes" />
        <x-stat-card label="Receita este mês" :value="$fmtMoney($revenue['this_month'])" subtitle="Mês corrente" />
        <x-stat-card label="Receita 12 meses" :value="$fmtMoney($revenue['last_12_months'])" subtitle="Últimos 12 meses" />
    </section>

    {{-- Global Charts --}}
    <section aria-label="Gráficos globais" class="mb-8 space-y-6">
        <x-chart
            id="admin-global-usage-chart"
            title="Utilização global ao longo do tempo (últimos 12 meses)"
            :config="$usageChartConfig"
            height="h-80"
        />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <x-chart
                id="admin-global-revenue-chart"
                title="Receita mensal (últimos 12 meses)"
                :config="$revenueChartConfig"
                height="h-72"
            />

            <x-chart
                id="admin-top-categories-chart"
                title="Top 5 categorias por dias-equipamento"
                :config="$topCategoriesChartConfig"
                height="h-72"
            />
        </div>
    </section>

    {{-- Overdue Rentals & Pending Orders Short Lists --}}
    <section aria-label="Alertas operacionais" class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-card>
            <x-slot:header>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-bold text-ink">Alugueres em atraso</h2>
                    <a href="{{ route('admin.rentals.index', ['overdue' => 1]) }}" class="text-xs font-semibold text-brand-700 hover:underline">
                        Ver todos →
                    </a>
                </div>
            </x-slot:header>

            @if ($overdueRentals->isEmpty())
                <p class="text-sm text-ink-muted">Sem alugueres em atraso neste momento.</p>
            @else
                <ul class="divide-y divide-stone-200 text-sm">
                    @foreach ($overdueRentals as $rental)
                        <li class="flex items-center justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                            <div>
                                <a href="{{ route('admin.rentals.show', $rental) }}" class="font-semibold text-ink hover:text-brand-700 hover:underline">
                                    Aluguer #{{ $rental->id_record }}
                                </a>
                                <p class="text-xs text-ink-muted">
                                    {{ $rental->client?->name ?? '—' }} · Limite: {{ $rental->max_return_date->format('d/m/Y') }}
                                </p>
                            </div>
                            <x-badge status="overdue" label="Em atraso" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

        <x-card>
            <x-slot:header>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-bold text-ink">Pedidos pendentes</h2>
                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-brand-700 hover:underline">
                        Ver todos →
                    </a>
                </div>
            </x-slot:header>

            @if ($pendingOrders->isEmpty())
                <p class="text-sm text-ink-muted">Sem pedidos pendentes de atribuição ou aprovação.</p>
            @else
                <ul class="divide-y divide-stone-200 text-sm">
                    @foreach ($pendingOrders as $order)
                        <li class="flex items-center justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                            <div>
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-ink hover:text-brand-700 hover:underline">
                                    Pedido #{{ $order->id }} ({{ $order->type === 'extension' ? 'Prolongamento' : 'Assistência' }})
                                </a>
                                <p class="text-xs text-ink-muted">
                                    {{ $order->client?->name ?? '—' }} · Aluguer #{{ $order->id_record }}
                                </p>
                            </div>
                            <x-badge :status="$order->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </section>

    {{-- Client List Widget --}}
    <section aria-label="Lista de clientes">
        <div class="mb-4 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h2 class="font-display text-xl font-bold text-ink">Clientes</h2>
                <p class="text-xs text-ink-muted">
                    Pesquise por nome ou e-mail e consulte estatísticas individuais ou force alterações.
                </p>
            </div>

            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-1 gap-2 sm:flex-initial">
                    <label for="dashboard-client-search" class="sr-only">Pesquisar clientes</label>
                    <x-input
                        id="dashboard-client-search"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Pesquisar cliente por nome ou e-mail..."
                        class="w-full sm:w-64"
                    />
                    <x-button type="submit" variant="secondary" size="sm">Pesquisar</x-button>
                </form>

                <x-button :href="route('admin.clients.index')" variant="ghost" size="sm">
                    Ver todos
                </x-button>
            </div>
        </div>

        @if ($clients->isEmpty())
            <x-empty-state
                title="Nenhum cliente encontrado"
                description="Não existem clientes correspondentes à pesquisa indicada."
            />
        @else
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">
                            <a href="{{ route('admin.dashboard', ['q' => $search, 'sort' => 'name', 'dir' => $nextDir('name')]) }}" class="hover:text-brand-400">
                                Cliente
                            </a>
                        </th>
                        <th class="px-4 py-3">Contacto</th>
                        <th class="px-4 py-3 text-right">
                            <a href="{{ route('admin.dashboard', ['q' => $search, 'sort' => 'rentals', 'dir' => $nextDir('rentals')]) }}" class="hover:text-brand-400">
                                Alugueres
                            </a>
                        </th>
                        <th class="px-4 py-3 text-right">
                            <a href="{{ route('admin.dashboard', ['q' => $search, 'sort' => 'active', 'dir' => $nextDir('active')]) }}" class="hover:text-brand-400">
                                Ativos
                            </a>
                        </th>
                        <th class="px-4 py-3 text-right">
                            <a href="{{ route('admin.dashboard', ['q' => $search, 'sort' => 'spent', 'dir' => $nextDir('spent')]) }}" class="hover:text-brand-400">
                                Total gasto
                            </a>
                        </th>
                        <th class="px-4 py-3">
                            <a href="{{ route('admin.dashboard', ['q' => $search, 'sort' => 'last_rental', 'dir' => $nextDir('last_rental')]) }}" class="hover:text-brand-400">
                                Último aluguer
                            </a>
                        </th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </x-slot:head>

                @foreach ($clients as $row)
                    @php $c = $row['client']; @endphp
                    <tr class="hover:bg-accent-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-ink">{{ $c->name }}</p>
                            <p class="text-xs text-ink-muted">{{ $c->email }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-ink-muted">
                            {{ $c->phone }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-ink">
                            {{ $row['rentals_count'] }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-ink">
                            {{ $row['active_count'] }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-ink">
                            <x-price :amount="$row['total_spent']" />
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-ink-muted">
                            {{ $row['last_rental_date']?->format('d/m/Y') ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <x-button :href="route('admin.clients.show', $c)" variant="secondary" size="sm">
                                Ver
                            </x-button>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            @if ($clients->hasPages())
                <div class="mt-6">
                    {{ $clients->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
