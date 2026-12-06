@extends('layout')

@section('title', $appName)

@section('content')
<div class="page">
    <section class="home-card">
        <p class="eyebrow">{{ $appName }}</p>
        <h1>{{ $message }}</h1>
        <p>Silnik widoków: Blade · konfiguracja: .env · ORM: Eloquent · siatka: DataTables (JSON z Eloquent)</p>
        <div class="home-actions">
            <a class="btn-primary" href="{{ route('customers.index') }}">Lista firm</a>
            <a class="btn-link" href="{{ route('eloquent') }}">Eloquent</a>
        </div>
    </section>
</div>
@endsection
