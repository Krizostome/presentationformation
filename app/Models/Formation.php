<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'duree_mois',
        'objectifs',
        'debouches',
        'prix',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
        'prix' => 'decimal:2'
    ];

    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }
}

