<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class DocumentJoint extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'documents_joints';

    protected $fillable = [
        'demande_id',
        'nom_fichier',
        'nom_original',
        'chemin',
        'type_document',
        'taille',
        'mime_type',
        'date_upload',
        'hash_fichier',
        'statut'
    ];

    protected $dates = ['date_upload', 'deleted_at'];

    protected $casts = [
        'date_upload' => 'datetime',
        'taille' => 'integer'
    ];

    /**
     * Relation avec Demande
     */
    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    /**
     * Obtenir l'URL du fichier
     */
    public function getUrlAttribute()
    {
        // Les documents sont sur disque privé — ne pas exposer d'URL publique
        // Le téléchargement se fait via la route sécurisée documents-joints.download
        return $this->fichierExiste()
            ? route('documents-joints.download', $this->id)
            : null;
    }

    /**
     * Obtenir la taille formatée
     */
    public function getTailleFormatteeAttribute()
    {
        $bytes = $this->taille;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Vérifier si le fichier existe
     */
    public function fichierExiste()
    {
        return Storage::disk('local')->exists($this->chemin);
    }

    /**
     * Supprimer le fichier physique
     */
    public function supprimerFichier()
    {
        if (Storage::disk('local')->exists($this->chemin)) {
            Storage::disk('local')->delete($this->chemin);
        }
    }

    /**
     * Scope pour filtrer par type de document
     */
    public function scopeParType($query, $type)
    {
        return $query->where('type_document', $type);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($document) {
            $document->supprimerFichier();
        });
    }
}
