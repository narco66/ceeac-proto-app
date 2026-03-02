<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $table = 'audit_logs';

    protected $fillable = [
        'event_type',
        'user_id',
        'ip',
        'user_agent',
        'cible_type',
        'cible_id',
        'old_values',
        'new_values',
        'description',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Enregistrer un événement d'audit.
     */
    public static function log(
        string $eventType,
        ?Model $cible = null,
        array $oldValues = [],
        array $newValues = [],
        ?string $description = null
    ): static {
        return static::create([
            'event_type'  => $eventType,
            'user_id'     => Auth::id(),
            'ip'          => Request::ip(),
            'user_agent'  => Request::userAgent(),
            'cible_type'  => $cible ? get_class($cible) : null,
            'cible_id'    => $cible?->getKey(),
            'old_values'  => $oldValues ?: null,
            'new_values'  => $newValues ?: null,
            'description' => $description,
            'created_at'  => now(),
        ]);
    }
}
