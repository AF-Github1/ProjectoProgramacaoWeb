@extends('layouts.app')

@section('title', '403 — Acesso negado')

@section('content')
    <section class="mx-auto max-w-lg rounded border border-neutral-200 bg-white p-8 text-center">
        <p class="text-sm font-semibold uppercase tracking-wide text-neutral-500">Erro 403</p>
        <h1 class="mt-2 text-2xl font-bold">Acesso negado</h1>
        <p class="mt-3 text-sm text-neutral-600">
            {{ $exception->getMessage() ?: 'Não tem permissão para aceder a esta página.' }}
        </p>
        <div class="mt-6">
            <a href="{{ route('home') }}" class="inline-block rounded bg-neutral-900 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-800">
                Voltar à página inicial
            </a>
        </div>
    </section>
@endsection
