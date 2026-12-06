<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <div class="page">
        <section class="home-card">
            <p class="eyebrow">{{ $appName }}</p>
            <h1>{{ $message->text }}</h1>
            <p>Silnik widoków: BladeOne · konfiguracja: .env · ORM: Eloquent · siatka: DataTables (JSON z Eloquent)</p>
            <div class="home-actions">
                <a class="btn-primary" href="/customers">Lista firm</a>
                <a class="btn-link" href="/eloquent">Eloquent</a>
            </div>
        </section>
    </div>
</body>
</html>
