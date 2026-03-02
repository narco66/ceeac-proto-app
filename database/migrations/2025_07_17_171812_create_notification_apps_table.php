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
        Schema::create('notifications_app', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilisateur_id')->constrained('users')->onDelete('cascade');
            $table->string('titre');
            $table->text('message');
            $table->enum('type', ['demande_soumise', 'demande_validee', 'demande_rejetee', 'document_genere', 'rappel', 'systeme']);
            $table->json('data')->nullable();
            $table->timestamp('date_envoi');
            $table->timestamp('date_lecture')->nullable();
            $table->boolean('lu')->default(false);
            $table->enum('priorite', ['basse', 'normale', 'haute', 'urgente'])->default('normale');
            $table->timestamps();

            $table->index('utilisateur_id');
            $table->index('type');
            $table->index('date_envoi');
            $table->index('lu');
            $table->index('priorite');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications_app');
    }
};
