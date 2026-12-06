<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eloquent – {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <div class="page">
        <header class="page-header">
            <div>
                <p class="eyebrow">{{ $appName }}</p>
                <h1>Sandbox Eloquent</h1>
                <p class="lead">{{ $title }}</p>
            </div>
            <div class="header-actions">
                <a class="btn-link" href="/">Strona główna</a>
                <a class="btn-link" href="/customers">Firmy</a>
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
                <li>Otwórz <code>src/Controllers/EloquentExamplesController.php</code></li>
                <li>Zakomentuj aktywny blok <code>$result = ...</code></li>
                <li>Odkomentuj inny przykład (np. <code>where</code>, <code>leftJoin</code>, <code>paginate</code>)</li>
                <li>Odśwież tę stronę – poniżej zobaczysz dane z bazy</li>
            </ol>
        </section>
    </div>
</body>
</html>
