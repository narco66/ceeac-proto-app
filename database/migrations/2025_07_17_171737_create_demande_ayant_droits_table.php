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
        Schema::create('demande_ayant_droit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained('demandes')->onDelete('cascade');
            $table->foreignId('ayant_droit_id')->constrained('ayants_droit')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['demande_id', 'ayant_droit_id']);
            $table->index('demande_id');
            $table->index('ayant_droit_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_ayant_droit');
    }
};
