<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'formation',
        'commentaire',
        'note',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
        'note' => 'integer'
    ];
}
