<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courriers', function (Blueprint $table) {
            $table->id();

            $table->string('numero_ordre')->unique();
            $table->year('annee');

            $table->string('nom_prenom');
            $table->string('cin')->nullable();
            $table->string('adresse')->nullable();

            $table->string('destination');
            $table->string('type_courrier');
            $table->string('type_attestation')->nullable();

            $table->date('date_reception');
            $table->text('objet')->nullable();

            $table->string('statut')->default('enregistre');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courriers');
    }
};