<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contrats', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('fournisseur')->nullable();
            $table->date('date_signature')->nullable();
            $table->date('date_expiration')->nullable();
            $table->decimal('montant', 10, 2)->nullable();
            $table->foreignId('projet_id')->constrained('projets')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contrats');
    }
};
