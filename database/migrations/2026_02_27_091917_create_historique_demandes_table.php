<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Journal métier lisible — cycle de vie des demandes (CdC §IV-10, §V-2.4)
     */
    public function up(): void
    {
        Schema::create('historique_demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained('demandes')->cascadeOnDelete();
            $table->string('action', 100); // creation|soumission|modif|validation|rejet|generation_doc|annulation
            $table->foreignId('auteur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('commentaire')->nullable();
            $table->string('statut_avant', 50)->nullable();
            $table->string('statut_apres', 50)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('demande_id');
            $table->index('auteur_id');
            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_demandes');
    }
};
