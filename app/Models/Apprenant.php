<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Formation;
use App\Models\Paiement;

class ApprenantController extends Controller
{
    public function dashboard()
    {
        $apprenant = Auth::user();

        // 🔹 Formations liées à l'apprenant
        $formations = $apprenant->formations()->with('cours')->get();

        // 🔹 Paiements
        $paiements = Paiement::where('user_id', $apprenant->id)->get();

        // 🔹 Notifications (placeholder)
        $notifications = []; // à remplir selon ton système de notifications

        return view('apprenant.dashboard', compact('apprenant', 'formations', 'paiements', 'notifications'));
    }

    // Exemple : envoyer disponibilité
    public function envoyerDisponibilite(Request $request)
    {
        $request->validate([
            'jour' => 'required|string',
            'heure_debut' => 'required',
            'heure_fin' => 'required',
        ]);

        Auth::user()->disponibilites()->create([
            'jour' => $request->jour,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
        ]);

        return redirect()->back()->with('success', 'Disponibilité envoyée !');
    }
}
