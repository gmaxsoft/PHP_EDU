<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers_regon', function (Blueprint $table) {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('customers_regon');
    }
};
