@extends('layout')

@section('title', $title . ' – ' . $appName)

@section('content')
<div class="page page-narrow">
    <header class="page-header">
        <div>
            <p class="eyebrow">{{ $appName }}</p>
            <h1>{{ $title }}</h1>
            <p class="lead">Formularz zapisu przez Eloquent (<code>Customer</code>).</p>
        </div>
        <a class="btn-link" href="{{ route('customers.index') }}">Wróć do listy</a>
    </header>

    @if (session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    <section class="panel form-panel">
        <form method="post" action="{{ $action }}" class="form-grid" novalidate>
            @csrf
            @if ($customer->exists)
                @method('PUT')
            @endif

            <label class="field">
                <span>Nazwa *</span>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required maxlength="255">
                @if (!empty($errorsBag['name']))
                    <em class="field-error">{{ $errorsBag['name'] }}</em>
                @endif
            </label>

            <label class="field">
                <span>KRS * (10 cyfr)</span>
                <input type="text" name="krs" value="{{ old('krs', $customer->krs) }}" required maxlength="10" inputmode="numeric">
                @if (!empty($errorsBag['krs']))
                    <em class="field-error">{{ $errorsBag['krs'] }}</em>
                @endif
            </label>

            <label class="field">
                <span>NIP (10 cyfr)</span>
                <input type="text" name="nip" value="{{ old('nip', $customer->nip) }}" maxlength="10" inputmode="numeric">
                @if (!empty($errorsBag['nip']))
                    <em class="field-error">{{ $errorsBag['nip'] }}</em>
                @endif
            </label>

            <label class="field">
                <span>Miasto</span>
                <input type="text" name="city" value="{{ old('city', $customer->city) }}" maxlength="120">
            </label>

            <label class="field field-wide">
                <span>Ulica</span>
                <input type="text" name="street" value="{{ old('street', $customer->street) }}" maxlength="255">
            </label>

            <label class="field">
                <span>Kod pocztowy</span>
                <input type="text" name="postal_code" value="{{ old('postal_code', $customer->postal_code) }}" maxlength="10">
            </label>

            <div class="form-actions field-wide">
                <button type="submit" class="btn-primary">Zapisz</button>
                <a class="btn-link" href="{{ route('customers.index') }}">Anuluj</a>
            </div>
        </form>
    </section>
</div>
@endsection
