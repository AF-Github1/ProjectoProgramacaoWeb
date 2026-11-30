@extends('layouts.app')

@section('title', config('app.name'))

@section('content')
    <section class="rounded border border-neutral-200 bg-white p-8">
        <h1 class="text-2xl font-bold">{{ config('app.name') }}</h1>
        <p class="mt-2 text-neutral-600">
            Plataforma de aluguer de equipamento e veículos de construção.
        </p>
    </section>
@endsection
