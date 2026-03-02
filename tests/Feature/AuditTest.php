<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Fonctionnaire;
use App\Models\Demande;
use App\Models\AuditLog;
use App\Models\HistoriqueDemande;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Tests de traçabilité : audit_logs et historique_demandes.
 */
class AuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_creation_demande_cree_entree_audit(): void
    {
        $user = User::factory()->create();
        $fonctionnaire = Fonctionnaire::factory()->create(['user_id' => $user->id]);
        $user->assignRole('fonctionnaire');

        $this->actingAs($user)->post(route('demandes.store'), [
            'type_demande'           => 'visa',
            'sous_type_demande'      => 'visa_diplomatique',
            'objet'                  => 'Test audit',
            'priorite'               => 'normale',
            'concerne_fonctionnaire' => '1',
        ]);

        $demande = Demande::where('fonctionnaire_id', $fonctionnaire->id)->first();
        $this->assertNotNull($demande);

        // Vérifier l'historique métier
        $this->assertDatabaseHas('historique_demandes', [
            'demande_id' => $demande->id,
            'action'     => HistoriqueDemande::ACTION_CREATION,
        ]);

        // Vérifier l'audit de conformité
        $this->assertDatabaseHas('audit_logs', [
            'event_type' => 'demande.created',
            'cible_type' => Demande::class,
            'cible_id'   => $demande->id,
        ]);
    }

    public function test_soumission_demande_cree_entree_historique(): void
    {
        $user = User::factory()->create();
        $fonctionnaire = Fonctionnaire::factory()->create(['user_id' => $user->id]);
        $user->assignRole('fonctionnaire');

        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $fonctionnaire->id,
            'statut'           => 'brouillon',
        ]);

        // Simuler le changement de statut (soumettreDemande nécessite un validateur disponible)
        $demande->update(['statut' => Demande::STATUT_SOUMISE]);

        $this->assertDatabaseHas('historique_demandes', [
            'demande_id'   => $demande->id,
            'action'       => HistoriqueDemande::ACTION_SOUMISSION,
            'statut_avant' => 'brouillon',
            'statut_apres' => 'soumise',
        ]);
    }
}
