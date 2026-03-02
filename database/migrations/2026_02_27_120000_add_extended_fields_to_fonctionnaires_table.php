<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ajoute les champs étendus du profil fonctionnaire (CdC §III-1.1).
 * Migration additive — aucun champ existant n'est supprimé.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fonctionnaires', function (Blueprint $table) {
            $table->string('grade')->nullable()->after('direction');
            $table->string('categorie')->nullable()->after('grade');
            $table->date('date_prise_service')->nullable()->after('categorie');
            $table->string('nationalite')->nullable()->after('date_prise_service');
            $table->string('pays_affectation')->nullable()->after('nationalite');
            $table->string('passeport_num')->nullable()->after('pays_affectation');
            $table->date('passeport_expire_at')->nullable()->after('passeport_num');
        });
    }

    public function down(): void
    {
        Schema::table('fonctionnaires', function (Blueprint $table) {
            $table->dropColumn([
                'grade',
                'categorie',
                'date_prise_service',
                'nationalite',
                'pays_affectation',
                'passeport_num',
                'passeport_expire_at',
            ]);
        });
    }
};
