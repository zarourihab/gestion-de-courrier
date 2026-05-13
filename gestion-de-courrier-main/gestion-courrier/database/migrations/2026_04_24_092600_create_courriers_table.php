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
            $table->integer('numero_ordre')->unique();
            $table->year('annee');
            $table->string('identifiant')->nullable();
            $table->string('impot')->nullable();
            $table->string('destination');
            $table->string('nom_prenom');
            $table->string('cin')->nullable();
            $table->string('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('type_courrier');             // ATTESTATION, RECLAMATION...
            $table->string('type_attestation')->nullable();
            $table->json('impots_concernes')->nullable();
            $table->json('annees_concernees')->nullable();
            $table->text('objet')->nullable();
            $table->text('remarque')->nullable();
            $table->string('reponse_au')->nullable();
            $table->date('date_reception');
            $table->enum('status', [
                'en_attente',
                'recu_subdivision',
                'reaffecte',
                'recu_gestionnaire',
                'traite',
                'rejete',
                'retrait',
            ])->default('en_attente');
            $table->timestamps();
        });

        Schema::create('receptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courrier_id')->constrained()->onDelete('cascade');
            $table->date('date_reception');
            $table->string('recu_par');         // nom utilisateur / rôle
            $table->string('unite_structurelle')->nullable();
            $table->timestamps();
        });

        Schema::create('reaffectations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courrier_id')->constrained()->onDelete('cascade');
            $table->string('ancienne_affectation');
            $table->string('nouvelle_affectation');
            $table->string('reaffecte_par');
            $table->date('date_reaffectation');
            $table->timestamps();
        });

        Schema::create('traitements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courrier_id')->constrained()->onDelete('cascade');
            $table->enum('decision', ['traite', 'rejete']);
            $table->date('date_traitement');
            $table->string('traite_par');
            $table->json('documents_livres')->nullable();
            $table->text('notes')->nullable();
            $table->string('envoyer_a')->nullable();
            // Rejet
            $table->json('motifs_rejet')->nullable();
            $table->date('date_rejet')->nullable();
            $table->text('remarques_rejet')->nullable();
            $table->timestamps();
        });

        Schema::create('retraits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courrier_id')->constrained()->onDelete('cascade');
            $table->integer('numero_depart');
            $table->date('date_retrait');
            $table->string('livre_par');
            $table->boolean('livree_interesse')->default(true);
            $table->boolean('par_poste')->default(false);
            // Mandataire
            $table->string('mandataire_nom')->nullable();
            $table->string('mandataire_cin')->nullable();
            $table->string('mandataire_procuration')->nullable();
            $table->string('mandataire_delivree')->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retraits');
        Schema::dropIfExists('traitements');
        Schema::dropIfExists('reaffectations');
        Schema::dropIfExists('receptions');
        Schema::dropIfExists('courriers');
    }
};