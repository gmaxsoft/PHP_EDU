# Blade w Laravel 13 – instrukcja

Blade to silnik szablonów Laravel. Pliki: `resources/views/**/*.blade.php`.

W **Laravel-CRUD** layout to `layout.blade.php`, a strony go rozszerzają (`@extends` / `@section`).

Kontroler zwraca widok:

```php
return view('customers.form', [
    'title' => 'Dodaj firmę',
    'customer' => $customer,
]);
```

`customers.form` → plik `resources/views/customers/form.blade.php`.

---

## 1. Wyświetlanie danych

| Składnia | Znaczenie |
|----------|-----------|
| `{{ $name }}` | Echo + escape HTML (bezpieczne) |
| `{!! $html !!}` | Echo **bez** escape (tylko zaufany HTML) |
| `{{ $name ?? 'brak' }}` | Wartość albo domyślna |
| `{{ $a ?: '—' }}` | Jak w PHP – puste → fallback |
| `@{{ $name }}` | Dosłownie `{{ $name }}` w HTML (np. dla Vue) |

```blade
<h1>{{ $title }}</h1>
<p>{{ $profile->nip ?: '—' }}</p>
<p>{{ $profile->employee_count ?? '—' }}</p>
```

Komentarz Blade (nie trafia do HTML):

```blade
{{-- to tylko komentarz w szablonie --}}
```

---

## 2. Layout: `@extends`, `@section`, `@yield`, `@stack`

### Layout (`resources/views/layout.blade.php`)

```blade
<title>@yield('title', $appName)</title>
@stack('styles')
...
@yield('content')
@stack('scripts')
```

- `@yield('content')` – miejsce na treść strony
- `@yield('title', $appName)` – sekcja z domyślną wartością
- `@stack('scripts')` – stos fragmentów (CSS/JS z podstron)

### Strona dziedzicząca

```blade
@extends('layout')

@section('title', 'Firmy – ' . $appName)

@section('content')
    <h1>Lista</h1>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.example.com/x.css">
@endpush

@push('scripts')
    <script src="https://cdn.example.com/x.js"></script>
@endpush
```

| Dyrektywa | Rola |
|-----------|------|
| `@extends('layout')` | Użyj layoutu |
| `@section('name') ... @endsection` | Wypełnij sekcję |
| `@section('name', 'tekst')` | Krótka sekcja w jednej linii |
| `@yield('name')` | Wstaw sekcję w layoutcie |
| `@parent` | Dołącz treść sekcji z layoutu (rzadziej) |
| `@push` / `@endpush` | Doklej do `@stack` |
| `@prepend` | Doklej na początek stacka |
| `@include('partials.nav')` | Wstaw inny widok |
| `@includeIf('x')` | Include tylko gdy plik istnieje |
| `@includeWhen($ok, 'x')` | Include warunkowo |

---

## 3. Warunki

### `@if` / `@elseif` / `@else` / `@endif`

```blade
@if (session('success'))
    <div class="flash flash-success">{{ session('success') }}</div>
@endif

@if ($customer->exists)
    @method('PUT')
@endif

@if (!empty($errorsBag['name']))
    <em class="field-error">{{ $errorsBag['name'] }}</em>
@elseif (!empty($errorsBag['krs']))
    <em class="field-error">{{ $errorsBag['krs'] }}</em>
@else
    {{-- brak błędów --}}
@endif
```

### `@unless` / `@endunless`

Odwrotność `if` (`unless ($x)` ≈ `if (!$x)`):

```blade
@unless ($pomoc->isEmpty())
    <table>...</table>
@endunless
```

### `@isset` / `@empty`

```blade
@isset($profile->regon)
    <p>REGON: {{ $profile->regon }}</p>
@endisset

@empty($profile->nip)
    <p>Brak NIP</p>
@endempty
```

### `@auth` / `@guest` (gdy jest logowanie)

```blade
@auth
    <p>Zalogowany: {{ auth()->user()->name }}</p>
@endauth

@guest
    <a href="/login">Zaloguj</a>
@endguest
```

### `@switch`

```blade
@switch($status)
    @case('Tak')
        <span class="badge badge-yes">Tak</span>
        @break
    @case('Nie')
        <span class="badge badge-no">Nie</span>
        @break
    @default
        <span>—</span>
@endswitch
```

Z projektu (profil – REGON / pomoc):

```blade
@if ($profile->regon)
    <dl>...</dl>
@else
    <p class="empty-note">Brak rekordu REGON.</p>
@endif

@if ($pomoc->isEmpty())
    <p>Brak dopasowanej pomocy.</p>
@else
    @foreach ($pomoc as $row)
        <tr>...</tr>
    @endforeach
@endif
```

---

## 4. Pętle

### `@foreach` / `@endforeach`

```blade
@foreach ($pomoc as $row)
    <tr>
        <td>{{ $row->beneficiary_name }}</td>
        <td>{{ number_format((float) $row->amount, 2, ',', ' ') }} {{ $row->currency }}</td>
        <td>{{ $row->granted_at?->format('Y-m-d') }}</td>
    </tr>
@endforeach
```

### `@forelse` – pętla + pusty stan

```blade
@forelse ($customers as $customer)
    <li>{{ $customer->name }}</li>
@empty
    <li>Brak firm.</li>
@endforelse
```

### `@for` / `@while`

```blade
@for ($i = 0; $i < 5; $i++)
    <span>{{ $i }}</span>
@endfor

@while ($condition)
    ...
@endwhile
```

### `$loop` w `@foreach`

| Pole | Znaczenie |
|------|-----------|
| `$loop->index` | 0, 1, 2… |
| `$loop->iteration` | 1, 2, 3… |
| `$loop->first` | pierwszy element? |
| `$loop->last` | ostatni? |
| `$loop->count` | liczba elementów |
| `$loop->even` / `$loop->odd` | parzysty / nieparzysty |

```blade
@foreach ($items as $item)
    <li class="{{ $loop->first ? 'is-first' : '' }}">
        {{ $loop->iteration }}. {{ $item }}
    </li>
@endforeach
```

### `@continue` / `@break`

```blade
@foreach ($rows as $row)
    @continue($row->hidden)
    @break($loop->iteration > 10)
    ...
@endforeach
```

---

## 5. Formularze – CSRF, metoda HTTP, old()

Laravel chroni POST/PUT/DELETE tokenem CSRF.

```blade
<form method="post" action="{{ $action }}">
    @csrf

    {{-- HTML umie tylko GET/POST → symulacja PUT/PATCH/DELETE --}}
    @method('PUT')

    <input type="text" name="name" value="{{ old('name', $customer->name) }}">
</form>
```

| Dyrektywa / helper | Znaczenie |
|--------------------|-----------|
| `@csrf` | Ukryte pole `_token` |
| `@method('PUT')` | Ukryte `_method=PUT` |
| `old('name')` | Wartość z poprzedniego requestu (po błędzie walidacji) |
| `old('name', $default)` | Old albo domyślna z modelu |

Flash z sesji (po redirectzie z kontrolera `->with('success', '...')`):

```blade
@if (session('success'))
    <div class="flash flash-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="flash flash-error">{{ session('error') }}</div>
@endif
```

Błędy walidacji Laravel (gdy używasz Form Request / `$request->validate()`):

```blade
@error('name')
    <em class="field-error">{{ $message }}</em>
@enderror

{{-- albo --}}
@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
```

W tym projekcie CRUD używa własnej tablicy `$errorsBag` (ręczna walidacja w kontrolerze) — idea ta sama co `@error`.

---

## 6. URL, trasy, assety

```blade
<a href="{{ route('customers.index') }}">Lista</a>
<a href="{{ route('customers.edit', $customer) }}">Edytuj</a>
<a href="{{ url('/customers/1') }}">Na sztywno</a>

<link rel="stylesheet" href="{{ asset('css/app.css') }}">
{{-- public/css/app.css → /css/app.css --}}
```

| Helper | Przykład |
|--------|----------|
| `route('name')` | Nazwana trasa z `routes/web.php` |
| `route('name', $model)` | Z parametrem (`customers/{customer}`) |
| `url('/path')` | Absolutny URL do ścieżki |
| `asset('css/app.css')` | Plik z `public/` |
| `secure_asset(...)` | Asset po HTTPS |

W JS (DataTables) często:

```blade
ajax: @json($dataUrl),
const showUrl = @json(url('/customers/__ID__'));
```

`@json($x)` = bezpieczne `json_encode` do JavaScript.

---

## 7. PHP w Blade

```blade
@php
    $label = $customer->exists ? 'Zapisz zmiany' : 'Dodaj';
@endphp

<button>{{ $label }}</button>
```

Krótko (rzadziej, czytelność spada):

```blade
@php($label = 'Dodaj')
```

Lepiej wyliczać dane w kontrolerze, a w widoku tylko renderować.

---

## 8. Komponenty (skrót)

Laravel ma też klasowe / anonimowe komponenty:

```blade
{{-- resources/views/components/alert.blade.php --}}
<div class="flash flash-{{ $type }}">{{ $slot }}</div>

{{-- użycie --}}
<x-alert type="success">Zapisano</x-alert>
```

W Laravel-CRUD na razie wystarczają layout + `@include` / `@push`. Komponenty warto dorzucić, gdy ten sam fragment HTML powtarza się wiele razy (flash, przyciski, badge).

---

## 9. Częste dyrektywy – ściąga

| Dyrektywa | Opis |
|-----------|------|
| `{{ }}` | Escape + echo |
| `{!! !!}` | Raw HTML |
| `@extends` / `@section` / `@yield` | Layout |
| `@include` | Fragment widoku |
| `@push` / `@stack` | CSS/JS na żądanie |
| `@if` `@elseif` `@else` `@endif` | Warunki |
| `@unless` | Negacja if |
| `@isset` `@empty` | isset / empty |
| `@auth` `@guest` | Stan logowania |
| `@foreach` `@forelse` `@for` `@while` | Pętle |
| `@switch` `@case` | Switch |
| `@csrf` `@method` | Formularze |
| `@error` | Błąd walidacji pola |
| `@json` | JSON do JS |
| `@php` | Blok PHP |
| `@vite` | Asset pipeline Vite (gdy używasz Vite) |
| `@dd($x)` / `@dump($x)` | Debug w widoku |

---

## 10. Jak to wygląda w Laravel-CRUD

```text
resources/views/
├── layout.blade.php          # @yield + @stack
├── home.blade.php            # @extends('layout')
├── customers/
│   ├── index.blade.php       # DataTables + @push('scripts')
│   ├── form.blade.php        # @csrf, @method, old(), flash
│   └── profile.blade.php     # @if REGON, @foreach pomoc
└── eloquent/
    └── index.blade.php       # sandbox JSON
```

Kontroler → widok:

```php
return view('customers.profile', [
    'profile' => $profile,
    'pomoc' => $pomoc,
]);
```

`$appName` jest współdzielone w `AppServiceProvider` (`View::share`), więc nie musisz go przekazywać w każdym `view()`.

---

## 11. Mini-przykład „od zera”

1. Layout już jest: `layout.blade.php`.
2. Nowy widok:

```blade
{{-- resources/views/customers/hello.blade.php --}}
@extends('layout')

@section('title', 'Hello')

@section('content')
<div class="page">
    <h1>Cześć, {{ $name }}</h1>

    @if ($vip)
        <p>Klient VIP</p>
    @endif

    <ul>
        @forelse ($items as $item)
            <li>{{ $loop->iteration }}. {{ $item }}</li>
        @empty
            <li>Pusto</li>
        @endforelse
    </ul>
</div>
@endsection
```

3. Trasa / kontroler:

```php
return view('customers.hello', [
    'name' => 'Anna',
    'vip' => true,
    'items' => ['A', 'B'],
]);
```

---

## 12. Dobre praktyki

- Zawsze `{{ }}` do danych użytkownika (XSS).
- Logikę biznesową trzymaj w kontrolerze / serwisie, nie w `@php`.
- Powtarzalny HTML → `@include` albo `<x-...>`.
- Formularze mutujące dane: `@csrf` (+ `@method` przy PUT/DELETE).
- CSS/JS tylko na wybranej stronie → `@push` do `@stack`.

Dokumentacja: [Blade](https://laravel.com/docs/13.x/blade).
