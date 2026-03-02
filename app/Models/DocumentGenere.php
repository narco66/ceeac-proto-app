<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentGenere extends Model
{
    use HasFactory;

    protected $table = 'documents_generes';

    protected $fillable = [
        'demande_id',
        'type_modele',
        'numero',
        'fichier_path',
        'signe',
        'checksum',
        'generated_by',
        'date_generation',
    ];

    protected $casts = [
        'signe'            => 'boolean',
        'date_generation'  => 'datetime',
    ];

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
