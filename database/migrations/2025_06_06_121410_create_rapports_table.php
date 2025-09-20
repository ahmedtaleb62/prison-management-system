<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rapports', function (Blueprint $table) {
            $table->id();

            // Clés étrangères
            $table->unsignedBigInteger('prisonnier_id');
            $table->unsignedBigInteger('medecin_id');

            // Colonnes du rapport
            $table->text('rapport');
            $table->string('fichier')->nullable(); // SUPPRIMÉ ->after('rapport')
            $table->date('date_rapport');

            // Définition des relations
            $table->foreign('prisonnier_id')->references('id')->on('prisonniers')->onDelete('cascade');
            $table->foreign('medecin_id')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapports');
    }
};
