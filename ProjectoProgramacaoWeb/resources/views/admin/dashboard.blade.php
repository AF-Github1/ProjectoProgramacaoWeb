@extends('layouts.app')

@section('title', 'Painel de administração — ' . config('app.name'))

@section('content')
    <section class="rounded border border-neutral-200 bg-white p-6">
        <h1 class="text-2xl font-bold">Painel de administração</h1>
        <p class="mt-2 text-sm text-neutral-600">
            Sessão iniciada como {{ auth('admin')->user()->name }}.
        </p>
    </section>
@endsection
