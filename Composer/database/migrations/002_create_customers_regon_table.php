<?php

declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

/**
 * Dane uzupełniające z REGON – powiązane z customers.
 */
return static function (): void {
    Capsule::schema()->dropIfExists('customers_regon');

    Capsule::schema()->create('customers_regon', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
        $table->string('regon', 14)->unique();
        $table->string('legal_form', 120)->nullable();
        $table->string('pkd_code', 10)->nullable();
        $table->string('pkd_description', 255)->nullable();
        $table->date('start_date')->nullable();
        $table->string('voivodeship', 80)->nullable();
        $table->string('county', 120)->nullable();
        $table->string('commune', 120)->nullable();
        $table->unsignedInteger('employee_count')->nullable();
        $table->timestamps();
    });
};
