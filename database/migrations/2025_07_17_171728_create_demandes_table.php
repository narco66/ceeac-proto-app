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
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fonctionnaire_id')->constrained('fonctionnaires')->onDelete('cascade');
            $table->string('numero_demande')->unique();
            $table->enum('type_demande', ['visa', 'carte_diplomatique', 'autorisation', 'franchise', 'immatriculation']);
            $table->string('sous_type_demande')->nullable();
            $table->string('objet');
            $table->text('description')->nullable();
            $table->enum('statut', ['brouillon', 'soumise', 'en_cours', 'validee', 'rejetee', 'terminee'])->default('brouillon');
            $table->enum('priorite', ['basse', 'normale', 'haute', 'urgente'])->default('normale');
            $table->timestamp('date_soumission')->nullable();
            $table->timestamp('date_traitement')->nullable();
            $table->timestamp('date_limite')->nullable();
            $table->text('commentaire_interne')->nullable();
            $table->string('numero_matricule_genere')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('numero_demande');
            $table->index(['fonctionnaire_id', 'statut']);
            $table->index('type_demande');
            $table->index('sous_type_demande');
            $table->index('statut');
            $table->index('priorite');
            $table->index('date_soumission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
