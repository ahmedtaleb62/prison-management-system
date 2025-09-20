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
        Schema::create('prisonniers', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('matricule')->unique();
            $table->enum('sex', ['Homme', 'Femme'])->default('Homme');
            $table->date('date_naissance');
            $table->string('crime');
            $table->date('date_arrestation');
            $table->foreignId('cellule_id')->constrained()->onDelete('cascade');
            $table->foreignId('officier_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('medecin_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('description')->nullable();
            $table->foreignId('avocat_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('etat', ['en attente de jugement', 'condamné', 'libéré'])->default('en attente de jugement');
            $table->date('date_fin_peine')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prisonniers');
    }
};
