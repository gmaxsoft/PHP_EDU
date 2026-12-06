<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil – {{ $profile->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <div class="page">
        <header class="page-header">
            <div>
                <p class="eyebrow">{{ $appName }}</p>
                <h1>{{ $profile->name }}</h1>
                <p class="lead">
                    Profil firmy – dane z <code>customers</code>
                    + JOIN <code>customers_regon</code>
                    + dopasowanie <code>customers_pomoc</code> po KRS/NIP.
                </p>
            </div>
            <div class="header-actions">
                <a class="btn-link" href="/customers/{{ $profile->id }}/edit">Edytuj</a>
                <a class="btn-link" href="/customers">Wróć do listy</a>
            </div>
        </header>

        <section class="panel profile-section">
            <h2>Dane podstawowe</h2>
            <dl class="profile-grid">
                <div><dt>ID</dt><dd>{{ $profile->id }}</dd></div>
                <div><dt>Nazwa</dt><dd>{{ $profile->name }}</dd></div>
                <div><dt>KRS</dt><dd>{{ $profile->krs }}</dd></div>
                <div><dt>NIP</dt><dd>{{ $profile->nip ?: '—' }}</dd></div>
                <div><dt>Ulica</dt><dd>{{ $profile->street ?: '—' }}</dd></div>
                <div><dt>Kod pocztowy</dt><dd>{{ $profile->postal_code ?: '—' }}</dd></div>
                <div><dt>Miasto</dt><dd>{{ $profile->city ?: '—' }}</dd></div>
                <div><dt>Utworzono</dt><dd>{{ $profile->created_at }}</dd></div>
            </dl>
        </section>

        <section class="panel profile-section">
            <h2>REGON (JOIN customers_regon)</h2>
            @if ($profile->regon)
                <dl class="profile-grid">
                    <div><dt>REGON</dt><dd>{{ $profile->regon }}</dd></div>
                    <div><dt>Forma prawna</dt><dd>{{ $profile->legal_form ?: '—' }}</dd></div>
                    <div><dt>PKD</dt><dd>{{ $profile->pkd_code ?: '—' }}</dd></div>
                    <div class="span-2"><dt>Opis PKD</dt><dd>{{ $profile->pkd_description ?: '—' }}</dd></div>
                    <div><dt>Data rozpoczęcia</dt><dd>{{ $profile->start_date ?: '—' }}</dd></div>
                    <div><dt>Województwo</dt><dd>{{ $profile->voivodeship ?: '—' }}</dd></div>
                    <div><dt>Powiat</dt><dd>{{ $profile->county ?: '—' }}</dd></div>
                    <div><dt>Gmina</dt><dd>{{ $profile->commune ?: '—' }}</dd></div>
                    <div><dt>Liczba pracowników</dt><dd>{{ $profile->employee_count ?? '—' }}</dd></div>
                </dl>
            @else
                <p class="empty-note">Brak rekordu REGON dla tej firmy.</p>
            @endif
        </section>

        <section class="panel profile-section">
            <h2>Pomoc de minimis (dopasowanie po KRS / NIP)</h2>
            @if ($pomoc->isEmpty())
                <p class="empty-note">
                    Brak dopasowanej pomocy. Tabela <code>customers_pomoc</code> nie ma FK –
                    rekordy łączymy warunkiem <code>pomoc.krs = firma.krs OR pomoc.nip = firma.nip</code>.
                </p>
            @else
                <div class="table-wrap">
                    <table class="simple-table">
                        <thead>
                            <tr>
                                <th>Beneficjent</th>
                                <th>Kwota</th>
                                <th>Data</th>
                                <th>Program</th>
                                <th>Decyzja</th>
                                <th>Organ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pomoc as $row)
                                <tr>
                                    <td>{{ $row->beneficiary_name }}</td>
                                    <td>{{ number_format((float) $row->amount, 2, ',', ' ') }} {{ $row->currency }}</td>
                                    <td>{{ $row->granted_at?->format('Y-m-d') }}</td>
                                    <td>{{ $row->program_name }}</td>
                                    <td>{{ $row->decision_number ?: '—' }}</td>
                                    <td>{{ $row->granting_authority ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</body>
</html>
