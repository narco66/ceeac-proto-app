<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Demande;
use App\Models\Fonctionnaire;
use App\Models\AyantDroit;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DemandeModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_demande_appartient_a_fonctionnaire()
    {
        $fonctionnaire = Fonctionnaire::factory()->create();
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $fonctionnaire->id,
        ]);

        $this->assertInstanceOf(Fonctionnaire::class, $demande->fonctionnaire);
        $this->assertEquals($fonctionnaire->id, $demande->fonctionnaire->id);
    }

    public function test_demande_peut_avoir_ayants_droit()
    {
        $fonctionnaire = Fonctionnaire::factory()->create();
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $fonctionnaire->id,
        ]);

        $ayantDroit = AyantDroit::factory()->create([
            'fonctionnaire_id' => $fonctionnaire->id,
        ]);

        $demande->ayantsDroit()->attach($ayantDroit);

        $this->assertCount(1, $demande->ayantsDroit);
        $this->assertEquals($ayantDroit->id, $demande->ayantsDroit->first()->id);
    }

    public function test_generation_numero_demande_automatique()
    {
        $demande = Demande::factory()->create();

        $this->assertNotNull($demande->numero_demande);
        $this->assertStringStartsWith('DEM-' . date('Y') . '-', $demande->numero_demande);
    }

    public function test_demande_peut_etre_modifiee_si_brouillon()
    {
        $demande = Demande::factory()->create(['statut' => 'brouillon']);
        $this->assertTrue($demande->peutEtreModifiee());
    }

    public function test_demande_peut_etre_modifiee_si_soumise()
    {
        $demande = Demande::factory()->create(['statut' => 'soumise']);
        $this->assertFalse($demande->peutEtreModifiee());
    }

    public function test_demande_ne_peut_pas_etre_modifiee_si_en_cours()
    {
        $demande = Demande::factory()->create(['statut' => 'en_cours']);
        $this->assertFalse($demande->peutEtreModifiee());
    }

    public function test_demande_peut_etre_supprimee_si_brouillon()
    {
        $demande = Demande::factory()->create(['statut' => 'brouillon']);
        $this->assertTrue($demande->peutEtreSupprimee());
    }

    public function test_demande_ne_peut_pas_etre_supprimee_si_soumise()
    {
        $demande = Demande::factory()->create(['statut' => 'soumise']);
        $this->assertFalse($demande->peutEtreSupprimee());
    }

    public function test_scope_par_statut()
    {
        Demande::factory()->create(['statut' => 'brouillon']);
        Demande::factory()->create(['statut' => 'soumise']);
        Demande::factory()->create(['statut' => 'validee']);

        $demandesBrouillon = Demande::parStatut('brouillon')->get();
        $demandesValidees = Demande::parStatut('validee')->get();

        $this->assertCount(1, $demandesBrouillon);
        $this->assertCount(1, $demandesValidees);
    }

    public function test_scope_par_type()
    {
        Demande::factory()->create(['type_demande' => 'visa']);
        Demande::factory()->create(['type_demande' => 'autorisation']);
        Demande::factory()->create(['type_demande' => 'visa']);

        $demandesVisa = Demande::parType('visa')->get();
        $demandesAutorisation = Demande::parType('autorisation')->get();

        $this->assertCount(2, $demandesVisa);
        $this->assertCount(1, $demandesAutorisation);
    }

    public function test_scope_recentes()
    {
        Demande::factory()->create(['created_at' => now()->subDays(5)]);
        Demande::factory()->create(['created_at' => now()->subDays(40)]);
        Demande::factory()->create(['created_at' => now()->subDays(10)]);

        $demandesRecentes = Demande::recentes(30)->get();
        $this->assertCount(2, $demandesRecentes);
    }
}
