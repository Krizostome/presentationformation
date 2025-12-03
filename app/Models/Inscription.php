<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'date_naissance',
        'niveau_etude',
        'formation_id',
        'statut',
        'type_inscription',
        'montant_paye',
        'paiement_complet'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'montant_paye' => 'decimal:2',
        'paiement_complet' => 'boolean'
    ];

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }
}

