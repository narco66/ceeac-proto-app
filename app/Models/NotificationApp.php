<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationApp extends Model
{
    use HasFactory;

    protected $table = 'notifications_app';

    protected $fillable = [
        'utilisateur_id',
        'titre',
        'message',
        'type',
        'data',
        'date_envoi',
        'date_lecture',
        'lu',
        'priorite'
    ];

    protected $dates = ['date_envoi', 'date_lecture'];

    protected $casts = [
        'date_envoi' => 'datetime',
        'date_lecture' => 'datetime',
        'lu' => 'boolean',
        'data' => 'array'
    ];

    // Constantes pour les types de notifications
    const TYPE_DEMANDE_SOUMISE = 'demande_soumise';
    const TYPE_DEMANDE_VALIDEE = 'demande_validee';
    const TYPE_DEMANDE_REJETEE = 'demande_rejetee';
    const TYPE_DOCUMENT_GENERE = 'document_genere';
    const TYPE_RAPPEL = 'rappel';
    const TYPE_SYSTEME = 'systeme';

    // Constantes pour les priorités
    const PRIORITE_BASSE = 'basse';
    const PRIORITE_NORMALE = 'normale';
    const PRIORITE_HAUTE = 'haute';
    const PRIORITE_URGENTE = 'urgente';

    /**
     * Relation avec User
     */
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    /**
     * Scope pour les notifications non lues
     */
    public function scopeNonLues($query)
    {
        return $query->where('lu', false);
    }

    /**
     * Scope pour les notifications par type
     */
    public function scopeParType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour les notifications récentes
     */
    public function scopeRecentes($query, $jours = 7)
    {
        return $query->where('date_envoi', '>=', now()->subDays($jours));
    }

    /**
     * Marquer comme lue
     */
    public function marquerCommeLue()
    {
        $this->update([
            'lu' => true,
            'date_lecture' => now()
        ]);
    }

    /**
     * Obtenir la classe CSS selon la priorité
     */
    public function getClassePrioriteAttribute()
    {
        return match($this->priorite) {
            self::PRIORITE_URGENTE => 'text-red-600',
            self::PRIORITE_HAUTE => 'text-orange-600',
            self::PRIORITE_NORMALE => 'text-blue-600',
            self::PRIORITE_BASSE => 'text-gray-600',
            default => 'text-gray-600'
        };
    }

    /**
     * Obtenir l'icône selon le type
     */
    public function getIconeAttribute()
    {
        return match($this->type) {
            self::TYPE_DEMANDE_SOUMISE => 'fas fa-paper-plane',
            self::TYPE_DEMANDE_VALIDEE => 'fas fa-check-circle',
            self::TYPE_DEMANDE_REJETEE => 'fas fa-times-circle',
            self::TYPE_DOCUMENT_GENERE => 'fas fa-file-alt',
            self::TYPE_RAPPEL => 'fas fa-bell',
            self::TYPE_SYSTEME => 'fas fa-cog',
            default => 'fas fa-info-circle'
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($notification) {
            if (!$notification->date_envoi) {
                $notification->date_envoi = now();
            }
        });
    }
}
