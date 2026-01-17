<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'photo',        // 👈
    'specialite',   // 👈
    'formation_id',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // --------------------------
    // 🔹 Roles helpers
    // --------------------------
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isFormateur()
    {
        return $this->role === 'formateur';
    }

    public function isApprenant()
    {
        return $this->role === 'apprenant';
    }

    // --------------------------
    // 🔹 Relations Cours
    // --------------------------
    // Cours suivis par l'apprenant (avec pivot is_paid)
    public function coursApprenant()
    {
        return $this->belongsToMany(Cours::class, 'cours_apprenant', 'apprenant_id', 'cours_id')
                    ->withPivot('is_paid', 'payment_date')
                    ->withTimestamps();
    }

    // Cours enseignés par le formateur
    public function cours()
    {
        return $this->hasMany(Cours::class, 'formateur_id');
        
    }

    // --------------------------
    // 🔹 Relations Formations
    // --------------------------
    // Formations auxquelles l'apprenant est inscrit (pivot is_paid)
   // User.php
 public function formations()
{
    return $this->belongsToMany(Formation::class)
                ->using(FormationUser::class) // Utilisation du modèle pivot
                ->withPivot('is_paid', 'payment_date', 'progress')
                ->withTimestamps();
}



    // Formations payées par l'apprenant
    public function paidFormations()
    {
        return $this->formations()->wherePivot('is_paid', true);
    }

    // Formations données par le formateur
    public function formationsDonnees()
    {
        return $this->hasMany(Formation::class, 'formateur_id');
    }

    // --------------------------
    // 🔹 Paiements
    // --------------------------
    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    // --------------------------
    // 🔹 Présences et Progressions
    // --------------------------
    public function presences()
    {
        return $this->hasMany(Presence::class, 'apprenant_id');
    }

    public function progressions()
    {
        return $this->hasMany(Progression::class, 'apprenant_id');
    }

    // --------------------------
    // 🔹 Notifications
    // --------------------------
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // --------------------------
    // 🔹 Emploi du temps (formateur)
    // --------------------------
    public function emploisDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, 'formateur_id');
    }

    // --------------------------
    // 🔹 Messages
    // --------------------------
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // --------------------------
    // 🔹 Helper pour vérifier si un apprenant a payé un cours
    // --------------------------
    public function aPayeCours(Cours $cours): bool
    {
        if ($this->isAdmin() || $this->isFormateur()) return true;

        return $this->coursApprenant()
                    ->where('cours_id', $cours->id)
                    ->wherePivot('is_paid', true)
                    ->exists();
    }
    // User.php


}
