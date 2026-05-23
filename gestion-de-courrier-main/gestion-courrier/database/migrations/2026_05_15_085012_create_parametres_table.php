<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50);        // type_courrier, motif_rejet, document_livre, remarque, objet
            $table->string('valeur', 255);
            $table->integer('ordre')->default(0);
            $table->timestamps();
        });

        // Seed initial data
        $now = now();

        // Types de courrier
        foreach (['ATTESTATION', 'RECLAMATION', 'DEMANDE', 'CORRESPONDANCE', 'RAPPORT'] as $i => $v) {
            DB::table('parametres')->insert(['type' => 'type_courrier', 'valeur' => $v, 'ordre' => $i + 1, 'created_at' => $now, 'updated_at' => $now]);
        }

        // Motifs de rejet
        $motifs = [
            'Dossier incomplet',
            'Demande hors délai',
            'Non conformité des documents',
            'Identifiant fiscal incorrect',
            'Demande non recevable',
            'Manque de pièces justificatives',
            'Erreur dans le formulaire',
            'Double demande',
        ];
        foreach ($motifs as $i => $v) {
            DB::table('parametres')->insert(['type' => 'motif_rejet', 'valeur' => $v, 'ordre' => $i + 1, 'created_at' => $now, 'updated_at' => $now]);
        }

        // Documents livrés
        $docs = [
            'Attestation', 'PPA', 'Certificat', 'Récépissé', 'Copie dossier',
            'Avis d\'imposition', 'Décision', 'Lettre de réponse',
        ];
        foreach ($docs as $i => $v) {
            DB::table('parametres')->insert(['type' => 'document_livre', 'valeur' => $v, 'ordre' => $i + 1, 'created_at' => $now, 'updated_at' => $now]);
        }

        // Remarques
        $remarques = [
            'Dossier en cours de traitement',
            'En attente de documents complémentaires',
            'Renvoyé à la direction',
            'Classé sans suite',
        ];
        foreach ($remarques as $i => $v) {
            DB::table('parametres')->insert(['type' => 'remarque', 'valeur' => $v, 'ordre' => $i + 1, 'created_at' => $now, 'updated_at' => $now]);
        }

        // Objets
        $objets = [
            'Demande d\'attestation fiscale',
            'Réclamation sur imposition',
            'Demande de remboursement',
            'Demande de renseignement',
            'Correspondance diverse',
        ];
        foreach ($objets as $i => $v) {
            DB::table('parametres')->insert(['type' => 'objet', 'valeur' => $v, 'ordre' => $i + 1, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres');
    }
};
