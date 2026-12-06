<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers_pomoc', function (Blueprint $table) {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('customers_pomoc');
    }
};
