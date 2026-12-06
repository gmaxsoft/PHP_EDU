@extends('layout')

@section('title', 'Eloquent – ' . $appName)

@section('content')
<div class="page">
    <header class="page-header">
        <div>
            <p class="eyebrow">{{ $appName }}</p>
            <h1>Sandbox Eloquent</h1>
            <p class="lead">{{ $title }}</p>
        </div>
        <div class="header-actions">
            <a class="btn-link" href="{{ route('home') }}">Strona główna</a>
            <a class="btn-link" href="{{ route('customers.index') }}">Firmy</a>
        </div>
    </header>

    <div class="flash flash-success">{{ $hint }}</div>

    <section class="panel">
        <h2 class="profile-section" style="margin-top:0">Wynik aktywnego przykładu</h2>
        <pre class="code-dump">{{ $resultJson }}</pre>
    </section>

    <section class="panel profile-section">
        <h2>Jak testować</h2>
        <ol class="howto">
            <li>Otwórz <code>app/Http/Controllers/EloquentExamplesController.php</code></li>
            <li>Zakomentuj aktywny blok <code>$result = ...</code></li>
            <li>Odkomentuj inny przykład (np. <code>where</code>, <code>leftJoin</code>, <code>paginate</code>)</li>
            <li>Odśwież tę stronę – poniżej zobaczysz dane z bazy</li>
            <li>W Laravel masz od razu <code>dd()</code> / <code>dump()</code> oraz <code>->dd()</code> / <code>->ddRawSql()</code></li>
        </ol>
    </section>
</div>
@endsection
