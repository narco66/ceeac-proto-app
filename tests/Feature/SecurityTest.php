<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Fonctionnaire;
use App\Models\AyantDroit;
use App\Models\Demande;
use App\Models\DocumentJoint;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Tests de sécurité : IDOR, accès documents, séparation des rôles.
 */
class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    // -----------------------------------------------------------------------
    // IDOR : un fonctionnaire ne peut pas accéder à la demande d'un autre
    // -----------------------------------------------------------------------

    public function test_fonctionnaire_ne_peut_pas_voir_demande_autre_fonctionnaire(): void
    {
        $user1 = User::factory()->create();
        $f1 = Fonctionnaire::factory()->create(['user_id' => $user1->id]);
        $user1->assignRole('fonctionnaire');

        $user2 = User::factory()->create();
        $f2 = Fonctionnaire::factory()->create(['user_id' => $user2->id]);
        $demande2 = Demande::factory()->create(['fonctionnaire_id' => $f2->id]);

        $response = $this->actingAs($user1)->get(route('demandes.show', $demande2));
        $response->assertStatus(403);
    }

    // -----------------------------------------------------------------------
    // IDOR ayants-droit : impossible d'associer l'ayant-droit d'un autre
    // -----------------------------------------------------------------------

    public function test_fonctionnaire_ne_peut_pas_associer_ayant_droit_autre_fonctionnaire(): void
    {
        $user1 = User::factory()->create();
        $f1 = Fonctionnaire::factory()->create(['user_id' => $user1->id]);
        $user1->assignRole('fonctionnaire');

        $user2 = User::factory()->create();
        $f2 = Fonctionnaire::factory()->create(['user_id' => $user2->id]);
        $ayantDroitAutre = AyantDroit::factory()->create(['fonctionnaire_id' => $f2->id]);

        $data = [
            'type_demande'         => 'visa',
            'sous_type_demande'    => 'visa_diplomatique',
            'objet'                => 'Test IDOR',
            'priorite'             => 'normale',
            'concerne_fonctionnaire' => '1',
            'ayants_droit'         => [$ayantDroitAutre->id],
        ];

        $response = $this->actingAs($user1)->post(route('demandes.store'), $data);
        $response->assertSessionHasErrors('ayants_droit.0');
    }

    // -----------------------------------------------------------------------
    // Documents : stockage sur disque privé
    // -----------------------------------------------------------------------

    public function test_upload_document_stocke_sur_disque_prive(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $fonctionnaire = Fonctionnaire::factory()->create(['user_id' => $user->id]);
        $user->assignRole('fonctionnaire');

        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $fonctionnaire->id,
            'statut' => 'brouillon',
        ]);

        $file = UploadedFile::fake()->create('passeport.pdf', 512, 'application/pdf');

        $this->actingAs($user)->post(route('documents-joints.store'), [
            'demande_id'    => $demande->id,
            'fichier'       => $file,
            'type_document' => 'passeport',
        ]);

        // Vérifier stockage sur local (privé)
        $doc = DocumentJoint::where('demande_id', $demande->id)->first();
        $this->assertNotNull($doc);
        Storage::disk('local')->assertExists($doc->chemin);

        // Vérifier que le fichier N'est PAS accessible directement via /storage
        $publicPath = storage_path('app/public/' . $doc->chemin);
        $this->assertFileDoesNotExist($publicPath);
    }

    // -----------------------------------------------------------------------
    // Accès document : un utilisateur non autorisé ne peut pas télécharger
    // -----------------------------------------------------------------------

    public function test_autre_fonctionnaire_ne_peut_pas_telecharger_document(): void
    {
        $user1 = User::factory()->create();
        $f1 = Fonctionnaire::factory()->create(['user_id' => $user1->id]);
        $user1->assignRole('fonctionnaire');

        $user2 = User::factory()->create();
        $f2 = Fonctionnaire::factory()->create(['user_id' => $user2->id]);
        $user2->assignRole('fonctionnaire');
        $demande2 = Demande::factory()->create(['fonctionnaire_id' => $f2->id]);
        $doc = DocumentJoint::factory()->create(['demande_id' => $demande2->id]);

        $response = $this->actingAs($user1)->get(route('documents-joints.download', $doc));
        $response->assertStatus(403);
    }

    // -----------------------------------------------------------------------
    // Statut annulee : annuler ne doit pas revenir à brouillon
    // -----------------------------------------------------------------------

    public function test_annuler_demande_met_statut_annulee(): void
    {
        $user = User::factory()->create();
        $f = Fonctionnaire::factory()->create(['user_id' => $user->id]);
        $user->assignRole('fonctionnaire');

        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $f->id,
            'statut'           => 'soumise',
        ]);

        $this->actingAs($user)->post(route('demandes.annuler', $demande));

        $this->assertEquals('annulee', $demande->fresh()->statut);
    }

    // -----------------------------------------------------------------------
    // RBAC : Secrétaire Général peut voir toutes les demandes
    // -----------------------------------------------------------------------

    public function test_secretaire_general_peut_voir_toutes_demandes(): void
    {
        $sg = User::factory()->create();
        $sg->assignRole('secretaire_general');

        $autreUser = User::factory()->create();
        $autreF = Fonctionnaire::factory()->create(['user_id' => $autreUser->id]);
        $demande = Demande::factory()->create(['fonctionnaire_id' => $autreF->id]);

        $response = $this->actingAs($sg)->get(route('demandes.show', $demande));
        $response->assertStatus(200);
    }

    // -----------------------------------------------------------------------
    // RBAC : Fonctionnaire ne peut pas accéder aux validations d'un autre
    // -----------------------------------------------------------------------

    public function test_fonctionnaire_ne_peut_pas_acceder_aux_validations(): void
    {
        $user = User::factory()->create();
        Fonctionnaire::factory()->create(['user_id' => $user->id]);
        $user->assignRole('fonctionnaire');

        $response = $this->actingAs($user)->get(route('validations.index'));
        // Un fonctionnaire n'a pas la permission validations.index → 403
        $response->assertStatus(403);
    }
}
