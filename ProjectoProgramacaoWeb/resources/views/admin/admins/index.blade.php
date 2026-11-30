@extends('layouts.app')

@section('title', 'Administradores — Administração')

@section('content')
    @php $currentAdminId = auth('admin')->id(); @endphp

    <x-breadcrumbs :items="[
        ['label' => 'Administração', 'href' => route('admin.dashboard')],
        ['label' => 'Administradores'],
    ]" />

    <div class="mb-6 flex flex-col items-start justify-between gap-4 border-b border-stone-200 pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Gestão de acessos</p>
            <h1 class="mt-1 font-display text-3xl font-bold text-ink">Administradores ({{ $admins->total() }})</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.admins.index') }}" class="flex gap-2">
                <x-input name="q" type="search" value="{{ $q }}" placeholder="Nome ou e-mail..." class="w-56" />
                <x-button type="submit" variant="secondary" size="sm">Pesquisar</x-button>
            </form>
            <x-button :href="route('admin.admins.create')" variant="primary" size="sm">+ Novo administrador</x-button>
        </div>
    </div>

    <x-table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3">Nome</th>
                <th class="px-4 py-3">E-mail</th>
                <th class="px-4 py-3">Permissão</th>
                <th class="px-4 py-3 text-right">Ações</th>
            </tr>
        </x-slot:head>
        @foreach ($admins as $item)
            <tr class="hover:bg-accent-50">
                <td class="px-4 py-3 font-semibold text-ink">
                    {{ $item->name }}
                    @if ((int) $item->id_admin === (int) $currentAdminId)
                        <span class="ml-1 text-xs font-normal text-brand-700">(você)</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-xs text-ink-muted">{{ $item->email }}</td>
                <td class="px-4 py-3">
                    <x-badge :status="$item->permission === \App\Enums\AdminPermission::Full ? 'reserved' : ($item->permission === \App\Enums\AdminPermission::Partial ? 'active' : 'pending')" :label="$item->permission->label()" />
                </td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('admin.admins.edit', $item)" variant="secondary" size="sm">Editar</x-button>
                        @if ((int) $item->id_admin !== (int) $currentAdminId)
                            <x-button type="button" variant="danger" size="sm" data-modal-open="del-admin-{{ $item->id_admin }}">Eliminar</x-button>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
    </x-table>

    @if ($admins->hasPages())
        <div class="mt-6">{{ $admins->links() }}</div>
    @endif

    @foreach ($admins as $item)
        @if ((int) $item->id_admin !== (int) $currentAdminId)
            <x-modal-confirm
                id="del-admin-{{ $item->id_admin }}"
                title="Eliminar administrador {{ $item->name }}"
                message="Tem a certeza que pretende remover esta conta de administrador?"
                :action="route('admin.admins.destroy', $item)"
                method="DELETE"
                confirm-label="Eliminar"
            />
        @endif
    @endforeach
@endsection
