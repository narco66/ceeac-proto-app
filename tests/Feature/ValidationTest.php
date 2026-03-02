<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Fonctionnaire;
use App\Models\Demande;
use App\Models\Validation;
use App\Services\WorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class ValidationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $fonctionnaire;
    protected $agent;
    protected $chef;
    protected $workflowService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->fonctionnaire = Fonctionnaire::factory()->create();
        $this->fonctionnaire->user->assignRole('fonctionnaire');

        $this->agent = Fonctionnaire::factory()->create();
        $this->agent->user->assignRole('agent_protocole');

        $this->chef = Fonctionnaire::factory()->create();
        $this->chef->user->assignRole('chef_service');

        $this->workflowService = app(WorkflowService::class);
    }

    public function test_agent_peut_voir_validations()
    {
        $response = $this->actingAs($this->agent->user)->get(route('validations.index'));
        $response->assertStatus(200);
        $response->assertSee('Validations à traiter');
    }

    public function test_workflow_creation_pour_nouvelle_demande()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => Demande::STATUT_BROUILLON,
        ]);

        $this->workflowService->initierWorkflow($demande);

        $this->assertDatabaseHas('validations', [
            'demande_id' => $demande->id,
            'valideur_id' => $this->agent->id,
            'etape' => 1,
            'statut' => 'en_attente',
        ]);

        $this->assertDatabaseHas('validations', [
            'demande_id' => $demande->id,
            'valideur_id' => $this->chef->id,
            'etape' => 2,
            'statut' => Validation::STATUT_EN_ATTENTE,
        ]);
    }

    public function test_soumission_demande_active_premiere_validation()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => Demande::STATUT_BROUILLON,
        ]);

        $this->workflowService->initierWorkflow($demande);
        $this->workflowService->soumettreDemande($demande);

        $demande->refresh();
        $this->assertEquals(Demande::STATUT_SOUMISE, $demande->statut);
        $this->assertNotNull($demande->date_soumission);

        $premiereValidation = $demande->validations()->where('etape', 1)->first();
        $this->assertEquals(Validation::STATUT_EN_ATTENTE, $premiereValidation->statut);
    }

    public function test_agent_peut_prendre_en_charge_validation()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => Demande::STATUT_SOUMISE,
        ]);

        $validation = Validation::factory()->create([
            'demande_id' => $demande->id,
            'valideur_id' => $this->agent->id,
            'etape' => 1,
            'statut' => Validation::STATUT_EN_ATTENTE,
        ]);

        $response = $this->actingAs($this->agent->user)->post(route('validations.prendre', $validation));
        $response->assertRedirect();

        $validation->refresh();
        $this->assertEquals(Validation::STATUT_EN_COURS, $validation->statut);
    }

    public function test_agent_peut_approuver_validation()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => Demande::STATUT_EN_COURS,
        ]);

        $validation = Validation::factory()->create([
            'demande_id' => $demande->id,
            'valideur_id' => $this->agent->id,
            'etape' => 1,
            'statut' => Validation::STATUT_EN_COURS,
        ]);

        $validationChef = Validation::factory()->create([
            'demande_id' => $demande->id,
            'valideur_id' => $this->chef->id,
            'etape' => 2,
            'statut' => Validation::STATUT_EN_ATTENTE,
        ]);

        $data = [
            'decision' => 'approuver',
            'commentaire' => 'Dossier conforme',
        ];

        $response = $this->actingAs($this->agent->user)->post(route('validations.process', $validation), $data);
        $response->assertRedirect();

        $validation->refresh();
        $this->assertEquals(Validation::STATUT_APPROUVEE, $validation->statut);
        $this->assertNotNull($validation->date_validation);

        $validationChef->refresh();
        $this->assertEquals(Validation::STATUT_EN_ATTENTE, $validationChef->statut);
    }

    public function test_agent_peut_rejeter_validation()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => Demande::STATUT_EN_COURS,
        ]);

        $validation = Validation::factory()->create([
            'demande_id' => $demande->id,
            'valideur_id' => $this->agent->id,
            'etape' => 1,
            'statut' => Validation::STATUT_EN_COURS,
        ]);

        $data = [
            'decision' => 'rejeter',
            'commentaire' => 'Documents manquants',
            'motif_rejet' => 'Passeport expiré',
        ];

        $response = $this->actingAs($this->agent->user)->post(route('validations.process', $validation), $data);
        $response->assertRedirect();

        $validation->refresh();
        $this->assertEquals(Validation::STATUT_REJETEE, $validation->statut);
        $this->assertEquals('Passeport expiré', $validation->motif_rejet);

        $demande->refresh();
        $this->assertEquals(Demande::STATUT_REJETEE, $demande->statut);
    }

    public function test_workflow_complet_validation()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => Demande::STATUT_BROUILLON,
        ]);

        // Initialiser le workflow
        $this->workflowService->initierWorkflow($demande);
        $this->workflowService->soumettreDemande($demande);

        // Validation par l'agent
        $validationAgent = $demande->validations()->where('etape', 1)->first();
        $this->workflowService->traiterValidation($validationAgent, [
            'decision' => 'approuver',
            'commentaire' => 'Validation agent OK',
        ]);

        $demande->refresh();
        $this->assertEquals(Demande::STATUT_EN_COURS, $demande->statut);

        // Validation par le chef
        $validationChef = $demande->validations()->where('etape', 2)->first();
        $this->workflowService->traiterValidation($validationChef, [
            'decision' => 'approuver',
            'commentaire' => 'Validation chef OK',
        ]);

        $demande->refresh();
        $this->assertEquals(Demande::STATUT_VALIDEE, $demande->statut);
        $this->assertNotNull($demande->date_traitement);
    }

    public function test_fonctionnaire_ne_peut_pas_valider()
    {
        $validation = Validation::factory()->create([
            'valideur_id' => $this->agent->id,
            'statut' => Validation::STATUT_EN_COURS,
        ]);

        $response = $this->actingAs($this->fonctionnaire->user)->get(route('validations.show', $validation));
        $response->assertStatus(403);
    }

    public function test_validation_motif_rejet_obligatoire()
    {
        $validation = Validation::factory()->create([
            'valideur_id' => $this->agent->id,
            'statut' => Validation::STATUT_EN_COURS,
        ]);

        $data = [
            'decision' => 'rejeter',
            'commentaire' => 'Rejet sans motif',
        ];

        $response = $this->actingAs($this->agent->user)->post(route('validations.process', $validation), $data);
        $response->assertSessionHasErrors(['motif_rejet']);
    }

    public function test_statut_workflow_detecte_etape_active_en_attente()
    {
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $this->fonctionnaire->id,
            'statut' => Demande::STATUT_BROUILLON,
        ]);

        $this->workflowService->initierWorkflow($demande);
        $this->workflowService->soumettreDemande($demande);

        $statut = $this->workflowService->getStatutWorkflow($demande->fresh());

        $this->assertEquals(1, $statut['etape_actuelle']);
        $this->assertEquals($this->agent->id, optional($statut['prochain_validateur'])->id);
    }
}
