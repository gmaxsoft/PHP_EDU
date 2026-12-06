# Service Container i Dependency Injection (Laravel 13)

**Service Container** (kontener usług) to „fabryka + rejestr” obiektów w Laravel.  
**Dependency Injection (DI)** to wstrzykiwanie zależności: klasa **nie tworzy** sama swoich współpracowników (`new Mailer()`), tylko **dostaje** je z zewnątrz (konstruktor / metoda).

Kontener łączy te dwa światy: gdy Laravel tworzy kontroler, **sam** rozwiązuje parametry konstruktora i podaje gotowe obiekty.

---

## 1. O co w tym chodzi?

Bez DI (ciasno sprzężone):

```php
class InvoiceService
{
    public function send(int $orderId): void
    {
        $mailer = new SmtpMailer('smtp.firma.pl', 587); // sztywne!
        $mailer->send(...);
    }
}
```

Problemy:

- nie podmienisz łatwo mailera w teście (mock),
- zmiana SMTP = edycja wielu klas,
- klasa zna szczegóły infrastruktury.

Z DI (luźno sprzężone):

```php
class InvoiceService
{
    public function __construct(
        private MailerInterface $mailer,
    ) {}

    public function send(int $orderId): void
    {
        $this->mailer->send(...);
    }
}
```

`InvoiceService` zależy od **kontraktu** (`MailerInterface`), nie od konkretnego `SmtpMailer`.  
Kontener wie: „gdy ktoś chce `MailerInterface`, daj `SmtpMailer`”.

---

## 2. Jak Laravel to robi automatycznie?

Gdy wchodzi request na kontroler:

```php
class OrderController extends Controller
{
    public function __construct(
        private InvoiceService $invoices,
    ) {}

    public function store(Request $request): RedirectResponse
    {
        $this->invoices->send((int) $request->input('order_id'));

        return redirect()->back();
    }
}
```

Nie piszesz:

```php
$controller = new OrderController(new InvoiceService(new SmtpMailer(...)));
```

Laravel:

1. widzi, że trzeba `OrderController`,
2. czyta konstruktor → potrzeba `InvoiceService`,
3. buduje `InvoiceService` → potrzeba `MailerInterface`,
4. sięga do bindingów / refleksji i składa drzewo obiektów,
5. woła `store(Request $request)` — `Request` też wstrzykuje.

To nazywa się **automatic resolution** (autowiązanie), gdy zależności da się zbudować przez type-hinty klas konkretnych albo zarejestrowane interfejsy.

---

## 3. Service Container – podstawowe API

Kontener jest dostępny jako `app()`, `App::…`, albo przez wstrzyknięcie `Illuminate\Contracts\Container\Container`.

### Pobranie / zbudowanie

```php
$mailer = app(SmtpMailer::class);
$mailer = app()->make(SmtpMailer::class);

// z parametrami konstruktorowymi (gdy trzeba)
$report = app()->make(ReportGenerator::class, [
    'year' => 2026,
]);
```

### `bind` – za każdym razem nowa instancja

```php
// AppServiceProvider::register()
$this->app->bind(MailerInterface::class, SmtpMailer::class);

// albo z closurą:
$this->app->bind(MailerInterface::class, function ($app) {
    return new SmtpMailer(
        host: config('mail.mailers.smtp.host'),
        port: (int) config('mail.mailers.smtp.port'),
    );
});
```

### `singleton` – jedna instancja na cykl requestu (i dalej w CLI)

```php
$this->app->singleton(ExchangeRateClient::class, function ($app) {
    return new ExchangeRateClient(config('services.nbp.key'));
});
```

Kolejne `app(ExchangeRateClient::class)` zwracają **ten sam** obiekt.

### `instance` – wrzuć już gotowy obiekt

```php
$client = new ExchangeRateClient('test-key');
app()->instance(ExchangeRateClient::class, $client);
```

Przydatne w testach.

### `contextual` – różni konsumenci, różni implementacje

```php
$this->app->when(OrderController::class)
    ->needs(MailerInterface::class)
    ->give(SmtpMailer::class);

$this->app->when(NewsletterJob::class)
    ->needs(MailerInterface::class)
    ->give(SesMailer::class);
```

---

## 4. Gdzie rejestrować bindingi?

Zazwyczaj w **Service Providerze**:

`app/Providers/AppServiceProvider.php`

```php
public function register(): void
{
    $this->app->bind(MailerInterface::class, SmtpMailer::class);
}

public function boot(): void
{
    // rzeczy po zbudowaniu kontenera: View::share, Gate, ...
}
```

- `register()` – tylko bindingi (bezpiecznie, jeszcze nie wszystko gotowe),
- `boot()` – logika startowa aplikacji.

Własny provider:

```bash
php artisan make:provider PaymentServiceProvider
```

i wpis w `bootstrap/providers.php` (Laravel 11+ / 13).

---

## 5. Interfejs + implementacja (przykład kompletny)

```php
namespace App\Contracts;

interface MailerInterface
{
    public function send(string $to, string $subject, string $body): void;
}
```

```php
namespace App\Services;

use App\Contracts\MailerInterface;

final class SmtpMailer implements MailerInterface
{
    public function __construct(
        private string $host,
        private int $port,
    ) {}

    public function send(string $to, string $subject, string $body): void
    {
        // wysyłka SMTP...
    }
}
```

```php
// AppServiceProvider::register()
$this->app->bind(MailerInterface::class, function () {
    return new SmtpMailer(
        (string) config('mail.mailers.smtp.host'),
        (int) config('mail.mailers.smtp.port'),
    );
});
```

```php
namespace App\Services;

use App\Contracts\MailerInterface;

final class InvoiceService
{
    public function __construct(
        private MailerInterface $mailer,
    ) {}

    public function sendCopy(string $email): void
    {
        $this->mailer->send($email, 'Faktura', '...');
    }
}
```

Kontroler prosi tylko o serwis:

```php
public function __construct(
    private InvoiceService $invoices,
) {}
```

W teście podmieniasz binding na fake:

```php
$this->app->instance(MailerInterface::class, new FakeMailer());
```

---

## 6. Method injection (wstrzyknięcie do metody)

Nie tylko konstruktor — też akcja kontrolera / closury routingu:

```php
public function show(Request $request, InvoiceService $invoices, int $order): View
{
    // $request i $invoices rozwiązuje kontener
    // $order bierze z trasy /orders/{order}
}
```

```php
Route::get('/report', function (ReportGenerator $report) {
    return $report->html();
});
```

---

## 7. Facades vs DI

Facade (`Mail::to(...)`, `DB::table(...)`) to **statyczny skrót** do obiektu z kontenera.

| Podejście | Przykład | Kiedy |
|-----------|----------|--------|
| Facade | `Cache::get('x')` | szybki kod w kontrolerze / jobie |
| DI | `function __construct(CacheRepository $cache)` | serwisy, łatwiejsze testy jednostkowe |

Pod spodem facade i tak sięga do Service Containera.  
W klasach domenowych / serwisach zwykle czyściej widać DI przez konstruktor.

---

## 8. Przykład w stylu API (jak w Laravel-API)

Kontroler nie tworzy serwisu ręcznie — dostaje go z kontenera:

```php
namespace App\Http\Controllers\Api\V1;

use App\Services\ProductService;

final class ProductController extends Controller
{
    public function __construct(
        private ProductService $products,
    ) {}

    public function index()
    {
        return response()->json($this->products->paginate(...));
    }
}
```

`ProductService` może z kolei dostać np. repository / klienta HTTP:

```php
final class ProductService
{
    public function __construct(
        private ProductRepository $repository,
    ) {}
}
```

Laravel złoży: `ProductController` → `ProductService` → `ProductRepository`.

---

## 9. `app()->call()` i helpery

```php
// wywołaj dowolną metodę z automatem DI
$result = app()->call([InvoiceService::class, 'send'], ['orderId' => 15]);

// closure z type-hintami
app()->call(function (MailerInterface $mailer) {
    $mailer->send('a@b.pl', 'Hi', '...');
});
```

Tagowanie (zaawansowane): kilka implementacji pod jednym tagiem, potem `tagged('reports')`.

---

## 10. Częste pułapki

| Problem | Przyczyna / rozwiązanie |
|---------|-------------------------|
| `Target [MailerInterface] is not instantiable` | Interfejs bez `bind` / `singleton` |
| `Unresolvable dependency` | Brak type-hinta albo prymityw bez wartości domyślnej / bez `make(..., [...])` |
| Singleton „pamięta” stan między requestami | W HTTP zwykle OK (nowy proces/worker); uważaj w długich workerach queue |
| `new` w środku serwisu | Omija kontener — trudniej testować i podmieniać |
| Cykliczna zależność A→B→A | Przemyśl projekt; czasem event / callback zamiast twardej pętli |

---

## 11. Mini-ściąga

```text
Request → Router → Kontener buduje Controller
                 → wstrzykuje serwisy (DI)
                 → Controller używa serwisów
                 → Response
```

```php
// rejestracja
app()->bind(Abc::class, Xyz::class);
app()->singleton(Abc::class, fn () => new Xyz());

// pobranie
app(Abc::class);

// DI w klasie
public function __construct(private Abc $abc) {}
```

**Po co:** luźne powiązania, testowalność, jedna konfiguracja składania obiektów, mniej `new` rozsianych po kodzie.

---

## 12. Ćwiczenia

1. Wydziel `CustomerExporter` z metodą `toArray(Customer $c)` i wstrzyknij go do kontrolera.
2. Zrób `MailerInterface` + `LogMailer` (tylko `Log::info`) i podepnij `bind` w `AppServiceProvider`.
3. W teście Feature podmień mailer przez `$this->app->instance(...)`.
4. Porównaj ten sam use-case na facade `Mail::` vs DI — który łatwiej zmockować w unit teście?

Dokumentacja: [Service Container](https://laravel.com/docs/13.x/container), [Service Providers](https://laravel.com/docs/13.x/providers).
