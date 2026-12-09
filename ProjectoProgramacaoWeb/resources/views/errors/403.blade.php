@extends('layouts.app')

@section('title', '403 — Acesso negado')

@section('content')
    <x-card class="mx-auto max-w-lg border-t-4 border-t-status-overdue text-center">
        <p class="text-xs font-bold uppercase tracking-widest text-status-overdue">Erro 403</p>
        <h1 class="mt-2 font-display text-3xl font-bold text-ink">Acesso negado</h1>
        @php
            $rawMessage = trim((string) $exception->getMessage());
            $displayMessage = ($rawMessage === '' || $rawMessage === 'This action is unauthorized.')
                ? 'Não tem permissão para aceder a esta página ou realizar esta ação.'
                : $rawMessage;
        @endphp
        <p class="mt-3 text-sm text-ink-muted">
            {{ $displayMessage }}
        </p>
        <div class="mt-6">
            <a href="{{ route('home') }}" class="btn btn-primary">
                Voltar à página inicial
            </a>
        </div>
    </x-card>
@endsection
