<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Demande extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'demandes';

    protected $fillable = [
        'fonctionnaire_id',
        'numero_demande',
        'type_demande',
        'sous_type_demande',
        'objet',
        'description',
        'statut',
        'priorite',
        'date_soumission',
        'date_traitement',
        'date_limite',
        'commentaire_interne',
        'numero_matricule_genere'
    ];

    protected $dates = ['date_soumission', 'date_traitement', 'date_limite', 'deleted_at'];

    protected $casts = [
        'date_soumission' => 'datetime',
        'date_traitement' => 'datetime',
        'date_limite' => 'datetime'
    ];

    // Constantes pour les types de demandes
    const TYPE_VISA = 'visa';
    const TYPE_CARTE_DIPLOMATIQUE = 'carte_diplomatique';
    const TYPE_AUTORISATION = 'autorisation';
    const TYPE_FRANCHISE = 'franchise';
    const TYPE_IMMATRICULATION = 'immatriculation';

    // Constantes pour les sous-types
    const SOUS_TYPE_VISA_DIPLOMATIQUE = 'visa_diplomatique';
    const SOUS_TYPE_VISA_COURTOISIE = 'visa_courtoisie';
    const SOUS_TYPE_AUTORISATION_ENTREE = 'autorisation_entree';
    const SOUS_TYPE_AUTORISATION_SORTIE = 'autorisation_sortie';

    // Constantes pour les statuts
    const STATUT_BROUILLON = 'brouillon';
    const STATUT_SOUMISE = 'soumise';
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_VALIDEE = 'validee';
    const STATUT_REJETEE = 'rejetee';
    const STATUT_TERMINEE = 'terminee';
    const STATUT_ANNULEE = 'annulee';

    /**
     * Relation avec Fonctionnaire
     */
    public function fonctionnaire()
    {
        return $this->belongsTo(Fonctionnaire::class);
    }

    /**
     * Relation avec DemandeAyantDroit
     */
    public function demandeAyantsDroit()
    {
        return $this->hasMany(DemandeAyantDroit::class);
    }

    /**
     * Relation avec AyantDroit via DemandeAyantDroit
     */
    public function ayantsDroit()
    {
        return $this->belongsToMany(AyantDroit::class, 'demande_ayant_droit', 'demande_id', 'ayant_droit_id');
    }

    /**
     * Relation avec Validation
     */
    public function validations()
    {
        return $this->hasMany(Validation::class)->orderBy('etape');
    }

    /**
     * Relation avec DocumentJoint
     */
    public function documentsJoints()
    {
        return $this->hasMany(DocumentJoint::class);
    }

    /**
     * Générer un numéro de demande automatiquement
     */
    public static function generateNumeroDemande()
    {
        $year = date('Y');
        $lastDemande = self::where('numero_demande', 'LIKE', "DEM-{$year}-%")
                          ->orderBy('id', 'desc')
                          ->first();

        $lastNumber = $lastDemande ? intval(substr($lastDemande->numero_demande, -4)) : 0;
        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        return "DEM-{$year}-{$newNumber}";
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeParStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeParType($query, $type)
    {
        return $query->where('type_demande', $type);
    }

    /**
     * Scope pour les demandes récentes
     */
    public function scopeRecentes($query, $jours = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($jours));
    }

    /**
     * Vérifier si la demande peut être modifiée
     */
    public function peutEtreModifiee()
    {
        return $this->statut === self::STATUT_BROUILLON;
    }

    /**
     * Vérifier si la demande peut être supprimée
     */
    public function peutEtreSupprimee()
    {
        return $this->statut === self::STATUT_BROUILLON;
    }

    /**
     * Obtenir la validation actuelle
     */
    public function getValidationActuelle()
    {
        return $this->validations()->where('statut', 'en_cours')->first();
    }

    /**
     * Obtenir le prochain validateur
     */
    public function getProchainValidateur()
    {
        $validationActuelle = $this->getValidationActuelle();
        if (!$validationActuelle) {
            return null;
        }

        $prochaineEtape = $validationActuelle->etape + 1;
        return $this->validations()->where('etape', $prochaineEtape)->first();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($demande) {
            if (!$demande->numero_demande) {
                $demande->numero_demande = self::generateNumeroDemande();
            }
            if (!$demande->date_soumission) {
                $demande->date_soumission = now();
            }
        });
    }
}
