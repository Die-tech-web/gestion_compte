<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('numero_compte')->unique();
            $table->string('titulaire');
            $table->string('type'); // e.g., "epargne", "cheque"
            $table->decimal('solde', 15, 2)->default(0);
            $table->string('devise');
            $table->timestamp('date_creation')->nullable();
            $table->string('statut')->default('actif'); // e.g., "actif", "bloque"
            $table->string('motif_blocage')->nullable();
            $table->timestamp('derniere_modification')->nullable();
            $table->integer('version')->default(1);
            $table->uuid('client_id')->nullable(); // Foreign key for client, if applicable
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
            $table->timestamps(); // This will add created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
