<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ajouter le statut 'annulee' à l'enum statut de la table demandes.
     * SQLite (dev) : recréer la colonne via alias.
     * MySQL (prod) : modifier l'enum directement.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            Schema::table('demandes', function (Blueprint $table) {
                $table->string('statut_new', 30)->default('brouillon')->after('statut');
            });
            DB::statement("UPDATE demandes SET statut_new = statut");
            Schema::table('demandes', function (Blueprint $table) {
                $table->dropColumn('statut');
            });
            Schema::table('demandes', function (Blueprint $table) {
                $table->renameColumn('statut_new', 'statut');
            });
        } else {
            DB::statement(
                "ALTER TABLE demandes MODIFY COLUMN statut " .
                "ENUM('brouillon','soumise','en_cours','validee','rejetee','terminee','annulee') " .
                "NOT NULL DEFAULT 'brouillon'"
            );
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver !== 'sqlite') {
            DB::statement(
                "ALTER TABLE demandes MODIFY COLUMN statut " .
                "ENUM('brouillon','soumise','en_cours','validee','rejetee','terminee') " .
                "NOT NULL DEFAULT 'brouillon'"
            );
        }
    }
};
