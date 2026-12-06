<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$title} – {$appName}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <div class="page page-narrow">
        <header class="page-header">
            <div>
                <p class="eyebrow">{$appName}</p>
                <h1>{$title}</h1>
                <p class="lead">Przykład kontrolera z odczytem z bazy przez PDO / <code>CustomerRepository</code>.</p>
            </div>
            <div class="header-actions">
                <a class="btn-link" href="/">Strona główna</a>
                <a class="btn-link" href="/customers">Firmy</a>
            </div>
        </header>

        <section class="panel">
            <h2>Stan tabeli <code>customers</code></h2>
            <p>Obecnie w bazie jest firm: <strong>{$customersCount}</strong>.</p>
            <p class="empty-note">Wartość pochodzi z <code>SELECT COUNT(*) FROM customers</code> (metoda <code>countAll()</code>).</p>
        </section>
    </div>
</body>
</html>
