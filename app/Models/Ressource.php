<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Cours;

class Ressource extends Model
{
    protected $fillable = [
        'cours_id',
        'titre',
        'description',
        'type',
        'fichier',
        'nom_original',
        'taille',
        'est_gratuit',
        'ordre',
    ];

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }
}
