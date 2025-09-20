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
       
            Schema::create('visites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prisonnier_id')->constrained()->onDelete('cascade');
            $table->string('nom_visiteur');
            $table->string('relation');
            $table->dateTime('date_visite');
            $table->text('remarques')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visites');
    }
};
