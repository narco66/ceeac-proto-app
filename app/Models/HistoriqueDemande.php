<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriqueDemande extends Model
{
    public $timestamps = false;

    protected $table = 'historique_demandes';

    protected $fillable = [
        'demande_id',
        'action',
        'auteur_id',
        'commentaire',
        'statut_avant',
        'statut_apres',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Constantes d'action
    const ACTION_CREATION   = 'creation';
    const ACTION_SOUMISSION = 'soumission';
    const ACTION_MODIF      = 'modification';
    const ACTION_VALIDATION = 'validation';
    const ACTION_REJET      = 'rejet';
    const ACTION_ANNULATION = 'annulation';
    const ACTION_GEN_DOC    = 'generation_document';
    const ACTION_RETOUR     = 'retour_correction';

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function auteur()
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }
}
