<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // role: chef_service | chef_subdivision | chef_section | gestionnaire
            $table->enum('role', [
                'chef_service',
                'chef_subdivision',
                'chef_section',
                'gestionnaire'
            ])->default('gestionnaire')->after('email');

            // unité structurelle à laquelle appartient l'utilisateur
            $table->string('unite')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'unite']);
        });
    }
};