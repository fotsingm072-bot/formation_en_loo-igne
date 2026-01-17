<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', // ou le nom de tes colonnes
    ];

    // Relations si nécessaire
    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
