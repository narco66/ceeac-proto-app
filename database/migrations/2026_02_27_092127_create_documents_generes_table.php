<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Documents officiels générés par le système (note verbale, lettre, récépissé).
     * Distincts des pièces jointes uploadées par les utilisateurs. (CdC §V-2.2)
     */
    public function up(): void
    {
        Schema::create('documents_generes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained('demandes')->cascadeOnDelete();
            $table->string('type_modele', 50); // note_verbale|lettre_immigration|recepisse
            $table->string('numero', 50)->nullable();
            $table->string('fichier_path')->nullable();
            $table->boolean('signe')->default(false);
            $table->string('checksum', 64)->nullable();
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('date_generation')->useCurrent();
            $table->timestamps();

            $table->index('demande_id');
            $table->index('type_modele');
            $table->index('date_generation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents_generes');
    }
};
