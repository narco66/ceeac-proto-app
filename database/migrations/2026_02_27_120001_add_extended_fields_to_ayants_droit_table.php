<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ajoute les champs étendus de l'ayant droit (CdC §III-1.2).
 * Migration additive — aucun champ existant n'est supprimé.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ayants_droit', function (Blueprint $table) {
            $table->enum('civilite', ['M.', 'Mme', 'Mlle'])->nullable()->after('prenom');
            $table->string('lieu_naissance')->nullable()->after('date_naissance');
            $table->string('nationalite')->nullable()->after('lieu_naissance');
            $table->string('passeport_num')->nullable()->after('nationalite');
            $table->date('passeport_expire_at')->nullable()->after('passeport_num');
        });
    }

    public function down(): void
    {
        Schema::table('ayants_droit', function (Blueprint $table) {
            $table->dropColumn([
                'civilite',
                'lieu_naissance',
                'nationalite',
                'passeport_num',
                'passeport_expire_at',
            ]);
        });
    }
};
