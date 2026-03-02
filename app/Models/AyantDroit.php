<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AyantDroit extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ayants_droit';

    protected $fillable = [
        'fonctionnaire_id',
        'nom',
        'prenom',
        'civilite',
        'lien_parente',
        'date_naissance',
        'lieu_naissance',
        'sexe',
        'nationalite',
        'passeport_num',
        'passeport_expire_at',
        'photo',
        'statut',
    ];

    protected $dates = ['date_naissance', 'passeport_expire_at', 'deleted_at'];

    protected $casts = [
        'date_naissance'      => 'date',
        'passeport_expire_at' => 'date',
    ];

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
     * Relation avec Demande via DemandeAyantDroit
     */
    public function demandes()
    {
        return $this->belongsToMany(Demande::class, 'demande_ayant_droit', 'ayant_droit_id', 'demande_id');
    }

    /**
     * Accesseur pour le nom complet
     */
    public function getNomCompletAttribute()
    {
        $parts = array_filter([$this->civilite, $this->nom, $this->prenom]);
        return implode(' ', $parts);
    }

    /**
     * Accesseur pour l'âge
     */
    public function getAgeAttribute()
    {
        return $this->date_naissance ? $this->date_naissance->age : null;
    }

    /**
     * Scope pour les ayants droit actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('statut', 'actif');
    }
}
