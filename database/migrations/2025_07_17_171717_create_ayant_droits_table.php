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
        Schema::create('ayants_droit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fonctionnaire_id')->constrained('fonctionnaires')->onDelete('cascade');
            $table->string('nom');
            $table->string('prenom');
            $table->enum('lien_parente', ['conjoint', 'enfant', 'parent', 'frere', 'soeur', 'autre']);
            $table->date('date_naissance');
            $table->enum('sexe', ['masculin', 'feminin']);
            $table->string('photo')->nullable();
            $table->enum('statut', ['actif', 'inactif'])->default('actif');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['fonctionnaire_id', 'nom', 'prenom']);
            $table->index('lien_parente');
            $table->index('date_naissance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ayants_droit');
    }
};
