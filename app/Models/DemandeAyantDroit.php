<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeAyantDroit extends Model
{
    use HasFactory;

    protected $table = 'demande_ayant_droit';

    protected $fillable = [
        'demande_id',
        'ayant_droit_id'
    ];

    /**
     * Relation avec Demande
     */
    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    /**
     * Relation avec AyantDroit
     */
    public function ayantDroit()
    {
        return $this->belongsTo(AyantDroit::class);
    }
}
