<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Fonctionnaire;
use App\Models\AyantDroit;
use App\Models\Demande;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DemandeTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $fonctionnaire;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->fonctionnaire = Fonctionnaire::factory()->create([
            'user_id' => $this->user->id,
        ]);
        $this->user->assignRole('fonctionnaire');
    }

    public function test_fonctionnaire_peut_voir_liste_demandes()
    {
        $response = $this->actingAs($this->user)->get(route('demandes.index'));
        $response->assertStatus(200);
        $response->assertSee('Mes demandes');
    }

    public function test_fonctionnaire_peut_creer_demande()
    {
        $response = $this->actingAs($this->user)->get(route('demandes.create'));
        $response->assertStatus(200);
        $response->assertSee('Nouvelle demande');
    }

    public function test_fonctionnaire_peut_soumettre_demande()
    {
        $demandeData = [
            'type_demande' => 'visa',
            'sous_type_demande' => 'visa_diplomatique',
            'objet' => 'Visa pour mission officielle',
            'description' => 'Mission de travail en France',
            'priorite' => 'normale',
            'concerne_fonctionnaire' => '1',
        ];

        $response = $this->actingAs($this->user)->post(route('demandes.store'), $demandeData);

        $response->assertRedirect();
        $this->assertDatabaseHas('demandes', [
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'type_demande' => 'visa',
            'objet' => 'Visa pour mission officielle',
            'statut' => 'brouillon',
        ]);
    }

    public function test_fonctionnaire_peut_soumettre_demande_avec_ayants_droit()
    {
        $ayantDroit = AyantDroit::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
        ]);

        $demandeData = [
            'type_demande' => 'visa',
            'sous_type_demande' => 'visa_diplomatique',
            'objet' => 'Visa pour mission familiale',
            'description' => 'Mission avec famille',
            'priorite' => 'normale',
            'concerne_fonctionnaire' => '1',
            'ayants_droit' => [$ayantDroit->id],
        ];

        $response = $this->actingAs($this->user)->post(route('demandes.store'), $demandeData);

        $response->assertRedirect();
        $demande = Demande::where('fonctionnaire_id', $this->fonctionnaire->id)->first();
        $this->assertNotNull($demande);
        $this->assertTrue($demande->ayantsDroit->contains($ayantDroit));
    }

    public function test_fonctionnaire_peut_joindre_documents()
    {
        Storage::fake('private');

        $file = UploadedFile::fake()->create('passeport.pdf', 1024);

        $demandeData = [
            'type_demande' => 'visa',
            'sous_type_demande' => 'visa_diplomatique',
            'objet' => 'Visa avec document',
            'priorite' => 'normale',
            'concerne_fonctionnaire' => '1',
            'documents' => [$file],
            'types_documents' => ['Passeport'],
        ];

        $response = $this->actingAs($this->user)->post(route('demandes.store'), $demandeData);

        $response->assertRedirect();
        $demande = Demande::where('fonctionnaire_id', $this->fonctionnaire->id)->first();
        $this->assertNotNull($demande);
        $this->assertCount(1, $demande->documentsJoints);
    }

    public function test_validation_champs_obligatoires()
    {
        $response = $this->actingAs($this->user)->post(route('demandes.store'), []);

        $response->assertSessionHasErrors(['type_demande', 'objet', 'priorite']);
    }

    public function test_fonctionnaire_peut_modifier_demande_brouillon()
    {
        // Pinned to 'franchise' to avoid random immatriculation (requires details_vehicule)
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut'           => 'brouillon',
            'type_demande'     => 'franchise',
            'sous_type_demande' => null,
        ]);

        $response = $this->actingAs($this->user)->get(route('demandes.edit', $demande));
        $response->assertStatus(200);

        $newData = [
            'type_demande' => 'franchise',
            'objet' => 'Objet modifié',
            'priorite' => 'haute',
            'concerne_fonctionnaire' => '1',
        ];

        $response = $this->actingAs($this->user)->put(route('demandes.update', $demande), $newData);
        $response->assertRedirect();

        $demande->refresh();
        $this->assertEquals('Objet modifié', $demande->objet);
        $this->assertEquals('haute', $demande->priorite);
    }

    public function test_fonctionnaire_ne_peut_pas_modifier_demande_soumise()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => 'soumise',
        ]);

        $response = $this->actingAs($this->user)->get(route('demandes.edit', $demande));
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_fonctionnaire_peut_supprimer_demande_brouillon()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => 'brouillon',
        ]);

        $response = $this->actingAs($this->user)->delete(route('demandes.destroy', $demande));
        $response->assertRedirect();
        $this->assertSoftDeleted($demande);
    }

    public function test_fonctionnaire_ne_peut_pas_supprimer_demande_soumise()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => 'soumise',
        ]);

        $response = $this->actingAs($this->user)->delete(route('demandes.destroy', $demande));
        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('demandes', ['id' => $demande->id]);
    }

    public function test_generation_numero_demande_unique()
    {
        $demande1 = Demande::factory()->create(['fonctionnaire_id' => $this->fonctionnaire->id]);
        $demande2 = Demande::factory()->create(['fonctionnaire_id' => $this->fonctionnaire->id]);

        $this->assertNotEquals($demande1->numero_demande, $demande2->numero_demande);
        $this->assertStringStartsWith('DEM-' . date('Y') . '-', $demande1->numero_demande);
        $this->assertStringStartsWith('DEM-' . date('Y') . '-', $demande2->numero_demande);
    }

    public function test_fonctionnaire_ne_peut_voir_que_ses_demandes()
    {
        $autreFonctionnaire = Fonctionnaire::factory()->create();
        $autreDemande = Demande::factory()->create([
            'fonctionnaire_id' => $autreFonctionnaire->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('demandes.show', $autreDemande));
        $response->assertStatus(403);
    }

    public function test_admin_peut_voir_toutes_demandes()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $autreFonctionnaire = Fonctionnaire::factory()->create();
        $autreDemande = Demande::factory()->create([
            'fonctionnaire_id' => $autreFonctionnaire->id,
        ]);

        $response = $this->actingAs($admin)->get(route('demandes.show', $autreDemande));
        $response->assertStatus(200);
    }
}
