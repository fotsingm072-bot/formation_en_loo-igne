<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formation;
use App\Models\Paiement;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Affiche la page de paiement
    public function show(Formation $formation)
    {
        $user = Auth::user();

        // Vérifie si l'apprenant a déjà payé cette formation
        $aPaye = $user->formations()
            ->where('formations.id', $formation->id)
            ->wherePivot('is_paid', true)
            ->exists();


// Marquer le paiement
$user->formations()->updateExistingPivot($formation->id, [
    'is_paid' => true,
    'payment_date' => now(),
]);

        // Si déjà payé, on peut afficher les cours directement
        return view('payment.page', compact('formation', 'aPaye'));
    }

    // Traitement Mobile Money MTN
    public function mobile(Formation $formation, Request $request)
    {
        $user = Auth::user();

        // Vérifie encore si déjà payé
        $aPaye = $user->formations()
            ->where('formations.id', $formation->id)
            ->wherePivot('is_paid', true)
            ->exists();

        if ($aPaye) {
            return redirect()->route('cours.showByFormation', $formation->id)
                ->with('success', 'Vous avez déjà payé cette formation.');
        }

        // Crée le paiement
        Paiement::create([
            'user_id' => $user->id,
            'formation_id' => $formation->id,
            'method' => 'MTN',
            'amount' => $formation->prix,
            'payment_date' => now(),
        ]);

        // Marque la formation comme payée dans le pivot
        $user->formations()->syncWithoutDetaching([
            $formation->id => ['is_paid' => true]
        ]);

        return redirect()->route('cours.showByFormation', $formation->id)
            ->with('success', 'Paiement effectué avec MTN Mobile Money.');
    }

    // Traitement Mobile Money Orange
    public function orange(Formation $formation, Request $request)
    {
        $user = Auth::user();

        $aPaye = $user->formations()
            ->where('formations.id', $formation->id)
            ->wherePivot('is_paid', true)
            ->exists();

        if ($aPaye) {
            return redirect()->route('cours.showByFormation', $formation->id)
                ->with('success', 'Vous avez déjà payé cette formation.');
        }

        Paiement::create([
            'user_id' => $user->id,
            'formation_id' => $formation->id,
            'method' => 'Orange',
            'amount' => $formation->prix,
            'payment_date' => now(),
        ]);

        $user->formations()->syncWithoutDetaching([
            $formation->id => ['is_paid' => true]
        ]);

        return redirect()->route('cours.showByFormation', $formation->id)
            ->with('success', 'Paiement effectué avec Orange Money.');
    }
}
