<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Firmy – {{ $appName }}</title>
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
                <p class="eyebrow">{{ $appName }}</p>
                <h1>Firmy (CRUD + Eloquent)</h1>
                <p class="lead">Lista z wyszukiwaniem, sortowaniem, paginacją oraz pełnym CRUD.</p>
            </div>
            <div class="header-actions">
                <a class="btn-link" href="/">Strona główna</a>
                <a class="btn-link" href="/eloquent">Eloquent</a>
            </div>
        </header>

        @if ($flash)
            <div class="flash flash-{{ $flash['type'] }}">{{ $flash['message'] }}</div>
        @endif

        <div class="toolbar">
            <form id="bulk-delete-form" method="post" action="/customers/delete">
                <button type="submit" class="btn-danger" id="bulk-delete-btn" disabled>Usuń zaznaczone</button>
            </form>
            <a class="btn-primary" href="/customers/create">Dodaj</a>
        </div>

        <section class="panel">
            <table id="customers-table" class="display" style="width:100%">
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
    <script>
        const bulkForm = document.getElementById('bulk-delete-form');
        const bulkBtn = document.getElementById('bulk-delete-btn');
        const checkAll = document.getElementById('check-all');

        function syncBulkButton() {
            const checked = document.querySelectorAll('.row-check:checked').length;
            bulkBtn.disabled = checked === 0;
            bulkBtn.textContent = checked > 0 ? `Usuń zaznaczone (${checked})` : 'Usuń zaznaczone';
        }

        function rebuildHiddenInputs() {
            bulkForm.querySelectorAll('input[name="ids[]"]').forEach((el) => el.remove());
            document.querySelectorAll('.row-check:checked').forEach((box) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = box.value;
                bulkForm.appendChild(input);
            });
        }

        const table = new DataTable('#customers-table', {
            serverSide: true,
            processing: true,
            ajax: @json($dataUrl),
            pageLength: 25,
            order: [[2, 'asc']],
            language: {
                url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/pl.json'
            },
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    className: 'col-check',
                    render: (id) => `<input type="checkbox" class="row-check" value="${id}">`
                },
                { data: 'id' },
                { data: 'name' },
                { data: 'krs' },
                { data: 'nip' },
                { data: 'city' },
                { data: 'street' },
                { data: 'postal_code' },
                { data: 'regon', orderable: false },
                {
                    data: 'pomoc',
                    render: (value) => value === 'Tak'
                        ? '<span class="badge badge-yes">Tak</span>'
                        : '<span class="badge badge-no">Nie</span>'
                },
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (id) => `<a class="action-link" href="/customers/${id}">Zobacz</a>`
                },
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (id) => `<a class="action-link" href="/customers/${id}/edit">Edytuj</a>`
                }
            ]
        });

        table.on('draw', () => {
            checkAll.checked = false;
            syncBulkButton();
        });

        document.querySelector('#customers-table').addEventListener('change', (event) => {
            if (event.target.classList.contains('row-check')) {
                syncBulkButton();
            }
        });

        checkAll.addEventListener('change', () => {
            document.querySelectorAll('.row-check').forEach((box) => {
                box.checked = checkAll.checked;
            });
            syncBulkButton();
        });

        bulkForm.addEventListener('submit', (event) => {
            rebuildHiddenInputs();
            const count = bulkForm.querySelectorAll('input[name="ids[]"]').length;
            if (count === 0) {
                event.preventDefault();
                return;
            }
            const ok = confirm(`Na pewno usunąć zaznaczone firmy (${count})? Tej operacji nie cofniesz.`);
            if (!ok) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>
