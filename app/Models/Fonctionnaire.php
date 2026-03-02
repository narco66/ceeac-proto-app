<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fonctionnaire extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fonctionnaires';

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'matricule',
        'email',
        'telephone',
        'poste',
        'direction',
        'grade',
        'categorie',
        'date_prise_service',
        'nationalite',
        'pays_affectation',
        'passeport_num',
        'passeport_expire_at',
        'adresse',
        'photo',
        'statut',
    ];

    protected $dates = ['deleted_at', 'date_prise_service', 'passeport_expire_at'];

    protected $casts = [
        'date_prise_service'  => 'date',
        'passeport_expire_at' => 'date',
    ];

    /**
     * Relation avec User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec AyantDroit
     */
    public function ayantsDroit()
    {
        return $this->hasMany(AyantDroit::class);
    }

    /**
     * Relation avec Demande
     */
    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    /**
     * Relation avec Validation (validateur)
     */
    public function validations()
    {
        return $this->hasMany(Validation::class, 'valideur_id');
    }

    /**
     * Générer un matricule automatiquement
     */
    public static function generateMatricule()
    {
        $lastFonctionnaire = self::orderBy('id', 'desc')->first();
        $lastNumber = $lastFonctionnaire ? intval(substr($lastFonctionnaire->matricule, -4)) : 0;
        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        return 'CEEAC' . $newNumber;
    }

    /**
     * Accesseur pour le nom complet
     */
    public function getNomCompletAttribute()
    {
        return $this->nom . ' ' . $this->prenom;
    }

    /**
     * Scope pour les fonctionnaires actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('statut', 'actif');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($fonctionnaire) {
            if (!$fonctionnaire->matricule) {
                $fonctionnaire->matricule = self::generateMatricule();
            }
        });
    }
}
