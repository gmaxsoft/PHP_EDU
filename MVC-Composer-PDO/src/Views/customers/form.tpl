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
                <p class="lead">Formularz zapisu przez PDO (<code>CustomerRepository</code>).</p>
            </div>
            <div class="header-actions">
                <a class="btn-link" href="/reports">Raporty</a>
                <a class="btn-link" href="/customers">Wróć do listy</a>
            </div>
        </header>

        {if $flash}
            <div class="flash flash-{$flash.type}">{$flash.message}</div>
        {/if}

        <section class="panel form-panel">
            <form method="post" action="{$action}" class="form-grid" novalidate>
                <label class="field">
                    <span>Nazwa *</span>
                    <input type="text" name="name" value="{$customer->name}" required maxlength="255">
                    {if isset($errors.name)}
                        <em class="field-error">{$errors.name}</em>
                    {/if}
                </label>

                <label class="field">
                    <span>KRS * (10 cyfr)</span>
                    <input type="text" name="krs" value="{$customer->krs}" required maxlength="10" inputmode="numeric">
                    {if isset($errors.krs)}
                        <em class="field-error">{$errors.krs}</em>
                    {/if}
                </label>

                <label class="field">
                    <span>NIP (10 cyfr)</span>
                    <input type="text" name="nip" value="{$customer->nip}" maxlength="10" inputmode="numeric">
                    {if isset($errors.nip)}
                        <em class="field-error">{$errors.nip}</em>
                    {/if}
                </label>

                <label class="field">
                    <span>Miasto</span>
                    <input type="text" name="city" value="{$customer->city}" maxlength="120">
                </label>

                <label class="field field-wide">
                    <span>Ulica</span>
                    <input type="text" name="street" value="{$customer->street}" maxlength="255">
                </label>

                <label class="field">
                    <span>Kod pocztowy</span>
                    <input type="text" name="postal_code" value="{$customer->postal_code}" maxlength="10">
                </label>

                <div class="form-actions field-wide">
                    <button type="submit" class="btn-primary">Zapisz</button>
                    <a class="btn-link" href="/customers">Anuluj</a>
                </div>
            </form>
        </section>
    </div>
</body>
</html>
