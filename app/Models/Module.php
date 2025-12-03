<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'formation_id',
        'nom',
        'description',
        'duree_heures'
    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }
}

