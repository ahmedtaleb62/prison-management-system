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
        Schema::create('demande_visites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prisonnier_id')->constrained()->onDelete('cascade');
            $table->foreignId('demandeur_id')->constrained('users')->onDelete('cascade');
            $table->enum('role_demandeur', ['doctor', 'lawyer']);
            $table->enum('statut', ['en_attente', 'acceptee', 'refusee'])->default('en_attente');
            $table->date('date_souhaitee'); // fournie par le demandeur
            $table->string('remarque');
            $table->date('date_validee')->nullable(); // si acceptée, sinon NULL
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_visites');
    }
};
