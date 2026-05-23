<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('bureau_ordre')->nullable()->after('unite');
            $table->boolean('forcer_retrait')->default(false)->after('bureau_ordre');
            $table->string('deuxieme_us')->nullable()->after('forcer_retrait');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bureau_ordre', 'forcer_retrait', 'deuxieme_us']);
        });
    }
};
