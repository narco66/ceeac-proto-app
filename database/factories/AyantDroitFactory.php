<?php

namespace Database\Factories;

use App\Models\Fonctionnaire;
use Illuminate\Database\Eloquent\Factories\Factory;

class AyantDroitFactory extends Factory
{
    private static array $noms = [
        'Ndong', 'Obiang', 'Mba', 'Nkoghe', 'Ondo', 'Moussavou', 'Oyono', 'Bekale',
        'Essono', 'Mengue', 'Nze', 'Mounanga', 'Ntoutoume', 'Pambou', 'Koumba',
        'Nguema', 'Engone', 'Minko', 'Nsayi', 'Biyoghe',
    ];

    private static array $prenomsMasculins = [
        'Jean', 'Paul', 'Pierre', 'Emmanuel', 'Christian', 'Joseph', 'Marcel',
        'François', 'Henri', 'Armand', 'Théodore', 'Michel', 'Alain', 'Rodrigue',
        'Serge', 'Bruno', 'Cyril', 'Kevin', 'Dylan', 'Nathan',
    ];

    private static array $prenomsFeminins = [
        'Marie', 'Christine', 'Élise', 'Sophie', 'Denise', 'Bernadette', 'Angélique',
        'Pauline', 'Claudine', 'Nathalie', 'Cécile', 'Rose', 'Thérèse', 'Laëtitia',
        'Cindy', 'Jessica', 'Élodie', 'Manon', 'Laura', 'Emma',
    ];

    private static array $villesNaissance = [
        'Libreville', 'Port-Gentil', 'Franceville', 'Oyem', 'Moanda',
        'Brazzaville', 'Pointe-Noire', 'Douala', 'Yaoundé', 'Bangui',
        'N\'Djamena', 'Kinshasa', 'Bujumbura', 'Kigali', 'Luanda', 'Malabo',
    ];

    private static array $nationalites = [
        'Gabonaise', 'Congolaise', 'Centrafricaine', 'Camerounaise', 'Tchadienne',
        'Française', 'Belge', 'Équato-Guinéenne', 'Burundaise', 'Rwandaise',
    ];

    public function definition(): array
    {
        $lienParente = fake()->randomElement([
            'conjoint', 'enfant', 'enfant', 'enfant', 'parent', 'frere', 'soeur', 'autre',
        ]);
        $sexe   = fake()->randomElement(['masculin', 'feminin']);
        $nom    = fake()->randomElement(self::$noms);
        $prenom = $sexe === 'masculin'
            ? fake()->randomElement(self::$prenomsMasculins)
            : fake()->randomElement(self::$prenomsFeminins);

        $civilite = $sexe === 'masculin' ? 'M.' : fake()->randomElement(['Mme', 'Mlle']);

        $dateNaissance = match ($lienParente) {
            'enfant'  => fake()->dateTimeBetween('-25 years', '-1 year'),
            'conjoint' => fake()->dateTimeBetween('-60 years', '-20 years'),
            default   => fake()->dateTimeBetween('-80 years', '-30 years'),
        };

        $hasPassport = fake()->boolean(55);

        return [
            'fonctionnaire_id'    => Fonctionnaire::factory(),
            'nom'                 => $nom,
            'prenom'              => $prenom,
            'civilite'            => $civilite,
            'lien_parente'        => $lienParente,
            'date_naissance'      => $dateNaissance->format('Y-m-d'),
            'lieu_naissance'      => fake()->randomElement(self::$villesNaissance),
            'sexe'                => $sexe,
            'nationalite'         => fake()->randomElement(self::$nationalites),
            'passeport_num'       => $hasPassport ? strtoupper(fake()->bothify('??######')) : null,
            'passeport_expire_at' => $hasPassport ? fake()->dateTimeBetween('now', '+10 years')->format('Y-m-d') : null,
            'statut'              => fake()->randomElement(['actif', 'actif', 'actif', 'inactif']),
        ];
    }

    public function conjoint(): static
    {
        return $this->state([
            'lien_parente'   => 'conjoint',
            'date_naissance' => fake()->dateTimeBetween('-55 years', '-20 years')->format('Y-m-d'),
        ]);
    }

    public function enfant(): static
    {
        return $this->state([
            'lien_parente'   => 'enfant',
            'date_naissance' => fake()->dateTimeBetween('-22 years', '-1 year')->format('Y-m-d'),
        ]);
    }
}
