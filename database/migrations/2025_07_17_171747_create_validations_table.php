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
        Schema::create('validations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained('demandes')->onDelete('cascade');
            $table->foreignId('valideur_id')->constrained('fonctionnaires')->onDelete('cascade');
            $table->integer('etape');
            $table->enum('statut', ['en_attente', 'en_cours', 'approuvee', 'rejetee'])->default('en_attente');
            $table->timestamp('date_validation')->nullable();
            $table->text('commentaire')->nullable();
            $table->enum('decision', ['approuver', 'rejeter', 'demander_modification'])->nullable();
            $table->text('motif_rejet')->nullable();
            $table->timestamps();

            $table->index(['demande_id', 'etape']);
            $table->index('valideur_id');
            $table->index('statut');
            $table->index('date_validation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('validations');
    }
};
