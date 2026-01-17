<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploiDuTemps extends Model
{
    use HasFactory;

    protected $fillable = [
        'jour',
        'heure_debut',
        'heure_fin',
        'formation_id',
        'formateur_id'
    ];

    public function formateur()
    {
        return $this->belongsTo(User::class, 'formateur_id');
    }

    public function formation()
    {
        return $this->belongsTo(Formation::class, 'formation_id');
    }

    public function cours()
    {
        return $this->hasMany(Cours::class, 'formation_id', 'formation_id')
                    ->whereColumn('formateur_id', 'formateur_id');
                    
  
        return $this->hasMany(Cours::class);
    
    }
}
