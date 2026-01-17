<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionCours extends Model
{
    use HasFactory;

    protected $table = 'questions_cours';

    protected $fillable = [
        'cours_id',
        'apprenant_id',
        'question',
        'reponse',
        'formateur_id',
        'repondu_at',
        'is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'repondu_at' => 'datetime',
    ];

   public function cours()
{
    return $this->belongsTo(Cours::class, 'cours_id');
}

public function apprenant()
{
    return $this->belongsTo(User::class, 'apprenant_id');
}

public function estRepondu()
{
    return !is_null($this->reponse);
}

}