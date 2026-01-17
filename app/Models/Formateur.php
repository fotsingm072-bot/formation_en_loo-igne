<?php

namespace App\Models;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use App\Models\EmploiDuTemps;
use Illuminate\Support\Facades\Auth;

class Formateur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'specialite',
        'photo',
    ];

    public $user;
    public $lien;

    public function __construct($user, $lien)
    {
        $this->user = $user;
        $this->lien = $lien;
    }

    public function build()
    {
        return $this->subject('Bienvenue sur la plateforme')
                    ->view('emails.formateur');
    }

    public function emploiDuTemps()
    {
        $formateur = Auth::user();

        $emplois = EmploiDuTemps::with('cours')
            ->where('formateur_id', $formateur->id)
            ->get();

        return view('formateur.emploi', compact('emplois'));
    }
}
