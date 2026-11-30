@extends('layouts.app')

@section('title', 'Painel do cliente — ' . config('app.name'))

@section('content')
    <section class="rounded border border-neutral-200 bg-white p-6">
        <h1 class="text-2xl font-bold">Painel do cliente</h1>
        <p class="mt-2 text-sm text-neutral-600">
            Bem-vindo, {{ auth('client')->user()->name }}.
        </p>
    </section>
@endsection
