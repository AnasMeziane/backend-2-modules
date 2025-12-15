<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reponse_etudiants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tentative_id')->constrained('tentatives')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            // Pour les questions ouvertes, cette colonne peut être null
            $table->foreignId('reponse_id')->nullable()->constrained('reponses')->nullOnDelete();

            // Pour les réponses libres
            $table->text('contenu_texte')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reponse_etudiants');
    }
};
