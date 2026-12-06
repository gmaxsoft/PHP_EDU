<?php

declare(strict_types=1);

/**
 * Slajd – REST API i API Resources
 *
 * Opcjonalnie: php "PHP-prezentacja/REST-API-i-API-Resources/przyklady.php"
 */

// ------------------------------------------------------------
// API Resources – jawny kontrakt JSON
// ------------------------------------------------------------
// JsonResource mapuje model → tablica pól widocznych w API.
// Oddziela schemat odpowiedzi od struktury Eloquent
// (ukrywasz pola wewnętrzne, formatujesz daty, zagnieżdżasz relacje).
// collection() + paginate() – listy z metadanymi paginacji.
// Wersjonowanie API (/api/v1) i spójne kody HTTP to osobna dyscyplina.

/*
class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,    // Zadziała – jawna reprezentacja
            'title' => $this->title,
        ];
    }
}

return PostResource::collection(Post::paginate()); // Zadziała
*/
