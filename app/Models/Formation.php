<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'formateur_id',
        'heure_debut',
        'heure_fin',
        'duree',
        'prix',
        'niveau',
        'image',
        'objectifs',
        'prerequis',
        'categorie',
        'is_active',
        'max_apprenants',
        'date_debut',
        'date_fin',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'is_active' => 'boolean',
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
    ];

    // Tous les cours liés à cette formation
    public function cours()
    {
        return $this->hasMany(Cours::class);
    }

    // Formateur principal de la formation
    public function formateur()
    {
        return $this->belongsTo(User::class, 'formateur_id');
    }

    // ✅ CORRECTION ICI - Les apprenants inscrits à la formation
    public function apprenants()
    {
        return $this->belongsToMany(User::class, 'formation_user')
                    ->where('users.role', 'apprenant')
                    ->withPivot('is_paid', 'payment_date', 'progress')
                    ->withTimestamps();
    }

    // Tous les utilisateurs (apprenants, formateurs, admins)
    public function users()
    {
        return $this->belongsToMany(User::class, 'formation_user')
                    ->using(FormationUser::class)
                    ->withPivot('is_paid', 'payment_date', 'progress')
                    ->withTimestamps();
    }

    // 🔹 Apprenants ayant payé
    public function apprenantsPayes()
    {
        return $this->apprenants()->wherePivot('is_paid', true);
    }

    // 🔹 Nombre d'inscrits
    public function getNombreInscritsAttribute()
    {
        return $this->apprenants()->count();
    }

    // 🔹 Places disponibles
    public function getPlacesDisponiblesAttribute()
    {
        if (!$this->max_apprenants) return null;
        return $this->max_apprenants - $this->nombre_inscrits;
    }

    // 🔹 Vérifier si la formation est complète
    public function estComplete()
    {
        return $this->max_apprenants && $this->nombre_inscrits >= $this->max_apprenants;
    }

    // 🔹 Durée totale des cours (en heures)
    public function getDureeTotaleCoursAttribute()
    {
        return $this->cours->sum(function($cours) {
            $debut = \Carbon\Carbon::parse($cours->heure_debut);
            $fin = \Carbon\Carbon::parse($cours->heure_fin);
            return $debut->diffInHours($fin);
        });
    }

    // 🔹 Scope pour les formations actives
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // 🔹 Scope par catégorie
    public function scopeCategorie($query, $categorie)
    {
        return $query->where('categorie', $categorie);
    }
}