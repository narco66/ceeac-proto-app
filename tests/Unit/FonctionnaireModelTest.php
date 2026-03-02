<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Fonctionnaire;
use App\Models\User;
use App\Models\AyantDroit;
use App\Models\Demande;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FonctionnaireModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_fonctionnaire_appartient_a_user()
    {
        $user = User::factory()->create();
        $fonctionnaire = Fonctionnaire::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->assertInstanceOf(User::class, $fonctionnaire->user);
        $this->assertEquals($user->id, $fonctionnaire->user->id);
    }

    public function test_fonctionnaire_peut_avoir_ayants_droit()
    {
        $fonctionnaire = Fonctionnaire::factory()->create();
        $ayantDroit = AyantDroit::factory()->create([
            'fonctionnaire_id' => $fonctionnaire->id,
        ]);

        $this->assertCount(1, $fonctionnaire->ayantsDroit);
        $this->assertEquals($ayantDroit->id, $fonctionnaire->ayantsDroit->first()->id);
    }

    public function test_fonctionnaire_peut_avoir_demandes()
    {
        $fonctionnaire = Fonctionnaire::factory()->create();
        $demande = Demande::factory()->create([
            'fonctionnaire_id' => $fonctionnaire->id,
        ]);

        $this->assertCount(1, $fonctionnaire->demandes);
        $this->assertEquals($demande->id, $fonctionnaire->demandes->first()->id);
    }

    public function test_generation_matricule_automatique()
    {
        $fonctionnaire = Fonctionnaire::factory()->create();

        $this->assertNotNull($fonctionnaire->matricule);
        $this->assertStringStartsWith('CEEAC', $fonctionnaire->matricule);
    }

    public function test_matricule_unique()
    {
        $fonctionnaire1 = Fonctionnaire::factory()->create();
        $fonctionnaire2 = Fonctionnaire::factory()->create();

        $this->assertNotEquals($fonctionnaire1->matricule, $fonctionnaire2->matricule);
    }

    public function test_nom_complet_accesseur()
    {
        $fonctionnaire = Fonctionnaire::factory()->create([
            'nom' => 'DUPONT',
            'prenom' => 'Jean',
        ]);

        $this->assertEquals('DUPONT Jean', $fonctionnaire->nom_complet);
    }

    public function test_scope_actifs()
    {
        Fonctionnaire::factory()->create(['statut' => 'actif']);
        Fonctionnaire::factory()->create(['statut' => 'inactif']);
        Fonctionnaire::factory()->create(['statut' => 'actif']);

        $fonctionnairesActifs = Fonctionnaire::actifs()->get();
        $this->assertCount(2, $fonctionnairesActifs);
    }

    public function test_generation_matricule_sequentiel()
    {
        $fonctionnaire1 = Fonctionnaire::factory()->create();
        $fonctionnaire2 = Fonctionnaire::factory()->create();

        $numero1 = intval(substr($fonctionnaire1->matricule, -4));
        $numero2 = intval(substr($fonctionnaire2->matricule, -4));

        $this->assertEquals($numero1 + 1, $numero2);
    }
}
