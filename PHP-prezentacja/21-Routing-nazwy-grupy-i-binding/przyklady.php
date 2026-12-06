<?php

declare(strict_types=1);

/**
 * Slajd – Routing: nazwy, grupy i binding
 *
 * Opcjonalnie: php "PHP-prezentacja/21-Routing-nazwy-grupy-i-binding/przyklady.php"
 */

// ------------------------------------------------------------
// Nazwy tras, grupy, model binding
// ------------------------------------------------------------
// ->name('...') daje stabilny identyfikator URL.
// route('admin.users.show', ...) generuje ścieżkę – bez hardcodu.
// prefix + name + middleware w group() porządkują panel /admin.
//
// Implicit binding: {user} → App\Models\User po kluczu (zwykle id).
// Brak rekordu → zwykle HTTP 404 (ModelNotFoundException).
// route:list -v pokazuje nazwy, middleware i akcje.

/*
Route::middleware('auth')->prefix('admin')
    ->name('admin.')->group(function () {
        Route::get('/users/{user}', [UserController::class, 'show'])
            ->name('users.show'); // Zadziała – nazwa: admin.users.show
    });

route('admin.users.show', ['user' => 1]); // Zadziała – generowanie URL

// php artisan route:list -v
*/

// Nie hardcoduj ścieżek w wielu miejscach – używaj route('nazwa', …)

// ------------------------------------------------------------
// Route Model Binding – co to jest?
// ------------------------------------------------------------
// Zamiast ręcznie pisać:
//   $user = User::findOrFail($id);
// Laravel sam wstawia model do parametru trasy {user},
// gdy sygnatura metody ma typ User $user.
//
// Brak rekordu → ModelNotFoundException → zwykle HTTP 404.
// Dzięki temu kontroler jest krótszy i trudniej „zapomnieć” o 404.

/*
// Implicit binding (najczęstsze):
// URL: /users/5  →  szuka User z id = 5
Route::get('/users/{user}', [UserController::class, 'show']);

class UserController extends Controller
{
    public function show(User $user) // Zadziała – Laravel wstrzyknie model
    {
        return view('users.show', ['user' => $user]);
    }
}

// Custom key – binding po innym polu niż id (np. slug):
Route::get('/posts/{post:slug}', [PostController::class, 'show']);
// URL: /posts/witaj-w-laravel  →  Post::where('slug', 'witaj-w-laravel')->firstOrFail()

// Albo na stałe w modelu:
// public function getRouteKeyName(): string { return 'slug'; }

// Scoped binding – potomek musi należeć do rodzica:
Route::get('/users/{user}/posts/{post}', function (User $user, Post $post) {
    // Zadziała tylko gdy $post->user_id === $user->id
    // (przy relacji users.posts i ->scopeBindings() / domyślnie w resource child)
    return $post;
})->scopeBindings();

// Opcjonalny parametr modelu:
Route::get('/users/{user?}', function (?User $user = null) {
    // Zadziała – brak {user} w URL → $user = null (nie 404)
});

// Explicit binding (rzadziej) – w RouteServiceProvider / AppServiceProvider:
// Route::model('user', User::class);
// Route::bind('user', fn (string $value) => User::where('email', $value)->firstOrFail());
*/

// Skrót:
// - {user} + User $user     → szuka po id (lub getRouteKeyName)
// - {post:slug}             → szuka po kolumnie slug
// - brak w bazie            → 404
// - nie hardcoduj /users/1  → route('users.show', $user) / ['user' => $user]
