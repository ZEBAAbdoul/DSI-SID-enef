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
        Schema::create('formation_type_piece', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('formation_id')->constrained('formations')->cascadeOnDelete();
            $table->foreignId('type_piece_id')->constrained('types_pieces')->cascadeOnDelete();
            $table->boolean('obligatoire')->default(true);
            $table->unsignedInteger('ordre')->default(0);
            $table->timestamps();

            $table->unique(['formation_id', 'type_piece_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formation_type_piece');
    }
};
