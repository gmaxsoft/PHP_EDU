<?php

declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

/**
 * Podstawowe dane firm (KRS + adres).
 */
return static function (): void {
    Capsule::schema()->dropIfExists('customers');

    Capsule::schema()->create('customers', function (Blueprint $table): void {
        $table->id();
        $table->string('name', 255);
        $table->string('krs', 10)->unique();
        $table->string('nip', 10)->nullable();
        $table->string('street', 255)->nullable();
        $table->string('postal_code', 10)->nullable();
        $table->string('city', 120)->nullable();
        $table->timestamps();
    });
};
