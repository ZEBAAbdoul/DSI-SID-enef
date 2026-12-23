<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enseignants', function (Blueprint $table) {
            $table->string('grade', 150)->nullable()->after('specialite');
            $table->text('biographie')->nullable()->after('grade');
            $table->json('competences')->nullable()->after('biographie');
            $table->string('photo_url')->nullable()->after('competences');
            $table->boolean('est_visible_public')->default(false)->after('statut');
            $table->unsignedInteger('ordre')->default(0)->after('est_visible_public');
        });
    }

    public function down(): void
    {
        Schema::table('enseignants', function (Blueprint $table) {
            $table->dropColumn([
                'grade',
                'biographie',
                'competences',
                'photo_url',
                'est_visible_public',
                'ordre',
            ]);
        });
    }
};