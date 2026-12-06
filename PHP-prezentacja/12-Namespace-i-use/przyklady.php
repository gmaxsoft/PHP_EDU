<?php

declare(strict_types=1);

/**
 * Slajd – Namespace i use
 *
 * Opcjonalnie: php "PHP-prezentacja/Namespace-i-use/przyklady.php"
 */

// ------------------------------------------------------------
// namespace i use
// ------------------------------------------------------------
// Namespace grupuje klasy (jak pakiety) i unika kolizji nazw:
// App\Models\User vs Vendor\Package\User.
//
// use importuje krótką nazwę do bieżącego zakresu –
// NIE ładuje pliku samodzielnie. Autoload (Composer PSR-4)
// mapuje FQCN na ścieżkę pliku i ładuje przy pierwszym użyciu.
//
// FQCN (Fully Qualified Class Name) = \Demo\Services\UserFinder
// Zawsze możesz pominąć use i pisać pełną nazwę z wiodącym \.
//
// W jednym pliku można mieć kilka bloków namespace { }
// (rzadkie w praktyce – zwykle jeden namespace = jeden plik).

namespace Demo\Services {
    final class UserFinder
    {
        public function find(int $id): string
        {
            return 'user-' . $id;
        }
    }
}

namespace {
    use Demo\Services\UserFinder;

    $finder = new UserFinder();              // Zadziała – po use
    $finder->find(1);                        // Zadziała
    $also = new \Demo\Services\UserFinder(); // Zadziała – FQCN
}
