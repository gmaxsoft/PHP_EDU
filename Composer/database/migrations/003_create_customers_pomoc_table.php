<?php

declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

/**
 * Pomoc de minimis – celowo bez FK do customers (może być niespójna).
 */
return static function (): void {
    Capsule::schema()->dropIfExists('customers_pomoc');

    Capsule::schema()->create('customers_pomoc', function (Blueprint $table): void {
        $table->id();
        $table->string('beneficiary_name', 255);
        $table->string('krs', 10)->nullable();
        $table->string('nip', 10)->nullable();
        $table->decimal('amount', 12, 2);
        $table->string('currency', 3)->default('PLN');
        $table->date('granted_at');
        $table->string('program_name', 255);
        $table->string('decision_number', 64)->nullable();
        $table->string('granting_authority', 255)->nullable();
        $table->timestamps();
    });
};
