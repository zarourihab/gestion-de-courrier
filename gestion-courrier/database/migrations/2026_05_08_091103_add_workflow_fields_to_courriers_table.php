<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courriers', function (Blueprint $table) {

            $table->string('current_role')->nullable();

            $table->string('previous_role')->nullable();

            $table->string('etat')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('courriers', function (Blueprint $table) {

            $table->dropColumn([
                'current_role',
                'previous_role',
                'etat'
            ]);

        });
    }
};