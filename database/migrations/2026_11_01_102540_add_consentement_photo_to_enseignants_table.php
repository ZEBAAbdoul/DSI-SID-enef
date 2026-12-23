<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enseignants', function (Blueprint $table) {
            $table->boolean('photo_publique')->default(false)->after('photo_url');
            $table->date('date_consentement')->nullable()->after('photo_publique');
            $table->string('autorisation_url')->nullable()->after('date_consentement'); // scan de l'autorisation signée
        });
    }

    public function down(): void
    {
        Schema::table('enseignants', function (Blueprint $table) {
            $table->dropColumn(['photo_publique', 'date_consentement', 'autorisation_url']);
        });
    }
};