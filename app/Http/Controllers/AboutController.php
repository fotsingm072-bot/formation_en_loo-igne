<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Formation;

class AboutController extends Controller
{
    /**
     * Affiche la page À propos
     */
    public function index()
    {
        // Tous les formateurs
        $formateurs = User::where('role', 'formateur')->get();

        // Toutes les formations (pour retrouver celles liées aux formateurs)
        $formations = Formation::all();

        return view('about', compact('formateurs', 'formations'));
    }
}
