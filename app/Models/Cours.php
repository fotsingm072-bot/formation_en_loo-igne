<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Ressource;
class Cours extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'formation_id',
        'formateur_id',
        'jour',
        'date',
        'heure_debut',
        'heure_fin',
        'support_path',
        'support_type',
        'support_size',
    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function formateur()
    {
        return $this->belongsTo(User::class, 'formateur_id');
    }


public function apprenants()
{
    return $this->formation->apprenants();
}
// App\Models\Cours.php
public function questions()
{
    return $this->hasMany(QuestionCours::class, 'cours_id');
}
 public function ressources()
    {
        return $this->hasMany(Ressource::class);
    }
}
