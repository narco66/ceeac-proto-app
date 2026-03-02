<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Validation extends Model
{
    use HasFactory;

    protected $table = 'validations';

    protected $fillable = [
        'demande_id',
        'valideur_id',
        'etape',
        'statut',
        'date_validation',
        'commentaire',
        'decision',
        'motif_rejet'
    ];

    protected $dates = ['date_validation'];

    protected $casts = [
        'date_validation' => 'datetime'
    ];

    // Constantes pour les statuts de validation
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_APPROUVEE = 'approuvee';
    const STATUT_REJETEE = 'rejetee';

    // Constantes pour les décisions
    const DECISION_APPROUVER = 'approuver';
    const DECISION_REJETER = 'rejeter';
    const DECISION_DEMANDER_MODIFICATION = 'demander_modification';

    /**
     * Relation avec Demande
     */
    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    /**
     * Relation avec Fonctionnaire (validateur)
     */
    public function validateur()
    {
        return $this->belongsTo(Fonctionnaire::class, 'valideur_id');
    }

    /**
     * Scope pour les validations en attente
     */
    public function scopeEnAttente($query)
    {
        return $query->where('statut', self::STATUT_EN_ATTENTE);
    }

    /**
     * Scope pour les validations en cours
     */
    public function scopeEnCours($query)
    {
        return $query->where('statut', self::STATUT_EN_COURS);
    }

    /**
     * Scope pour un validateur spécifique
     */
    public function scopeParValidateur($query, $valideurId)
    {
        return $query->where('valideur_id', $valideurId);
    }

    /**
     * Vérifier si la validation peut être traitée
     */
    public function peutEtreTraitee()
    {
        return in_array($this->statut, [self::STATUT_EN_ATTENTE, self::STATUT_EN_COURS]);
    }
}
