<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE courriers MODIFY COLUMN status ENUM(
            'en_attente',
            'recu_subdivision',
            'reaffecte',
            'recu_gestionnaire',
            'en_cours',
            'traite',
            'rejete',
            'retrait'
        ) NOT NULL DEFAULT 'en_attente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE courriers MODIFY COLUMN status ENUM(
            'en_attente',
            'recu_subdivision',
            'reaffecte',
            'recu_gestionnaire',
            'traite',
            'rejete',
            'retrait'
        ) NOT NULL DEFAULT 'en_attente'");
    }
};
