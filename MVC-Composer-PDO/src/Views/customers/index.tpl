<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Firmy – {$appName}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <div class="page">
        <header class="page-header">
            <div>
                <p class="eyebrow">{$appName}</p>
                <h1>Firmy (CRUD + PDO)</h1>
                <p class="lead">Lista z wyszukiwaniem, sortowaniem, paginacją oraz pełnym CRUD.</p>
            </div>
            <div class="header-actions">
                <a class="btn-link" href="/">Strona główna</a>
                <a class="btn-link" href="/reports">Raporty</a>
            </div>
        </header>

        {if $flash}
            <div class="flash flash-{$flash.type}">{$flash.message}</div>
        {/if}

        <div class="toolbar">
            <form id="bulk-delete-form" method="post" action="/customers/delete">
                <button type="submit" class="btn-danger" id="bulk-delete-btn" disabled>Usuń zaznaczone</button>
            </form>
            <a class="btn-primary" href="/customers/create">Dodaj</a>
        </div>

        <section class="panel">
            <table id="customers-table" class="display" style="width:100%" data-data-url="{$dataUrl|escape:'html'}">
                <thead>
                    <tr>
                        <th class="col-check">
                            <input type="checkbox" id="check-all" title="Zaznacz widoczne">
                        </th>
                        <th>ID</th>
                        <th>Nazwa</th>
                        <th>KRS</th>
                        <th>NIP</th>
                        <th>Miasto</th>
                        <th>Ulica</th>
                        <th>Kod</th>
                        <th>REGON</th>
                        <th>Pomoc</th>
                        <th>Profil</th>
                        <th>Akcja</th>
                    </tr>
                </thead>
            </table>
        </section>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="/assets/js/customers-index.js"></script>
</body>
</html>

