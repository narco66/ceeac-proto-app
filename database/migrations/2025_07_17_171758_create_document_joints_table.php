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
        Schema::create('documents_joints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained('demandes')->onDelete('cascade');
            $table->string('nom_fichier');
            $table->string('nom_original');
            $table->string('chemin');
            $table->string('type_document');
            $table->bigInteger('taille');
            $table->string('mime_type');
            $table->timestamp('date_upload');
            $table->string('hash_fichier');
            $table->enum('statut', ['actif', 'supprime'])->default('actif');
            $table->timestamps();
            $table->softDeletes();

            $table->index('demande_id');
            $table->index('type_document');
            $table->index('date_upload');
            $table->index('hash_fichier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents_joints');
    }
};
