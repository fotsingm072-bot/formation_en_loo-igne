<?php

namespace App\Http\Controllers;


use App\Models\Formation;
use App\Models\Cours;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FormationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

  
 public function index()
{
    $user = auth()->user();

    if ($user->isApprenant()) {
        // Récupère toutes les formations (pour affichage)
        $formations = Formation::with('cours')->get();

        // IDs des formations payées
        $paidFormationIds = $user->formations()
                                 ->wherePivot('is_paid', 1)
                                 ->pluck('formations.id')
                                 ->toArray();
    } else {
        // Formateur/Admin : toutes les formations et leurs cours
        $formations = Formation::with('cours')->get();
        $paidFormationIds = []; // inutile pour eux
    }

    return view('formations.index', compact('formations', 'paidFormationIds'));
}

/**
 * Affiche tous les cours d'une formation
 */
public function showByFormation($formationId)
{
    $formation = Formation::with('cours.formateur')->findOrFail($formationId);
    $user = auth()->user();

    // Vérifie si l'apprenant a payé
    $aPaye = $user->isAdmin() || $user->isFormateur() ||
             $user->formations()
                  ->where('formations.id', $formationId)
                  ->wherePivot('is_paid', true)
                  ->exists();

    if ($user->isApprenant() && !$aPaye) {
        return redirect()->route('formations.index')
                         ->with('error', 'Vous devez payer cette formation pour accéder aux cours 🔒');
    }

    // Tous les cours de la formation
    $cours = $formation->cours;

    return view('cours.showByFormation', compact('cours', 'formation', 'aPaye'));
}

/**
 * Détail d'une formation et ses cours
 */
public function show(Formation $formation)
{
    $user = auth()->user();

    /**
     * 1. Vérifier l'accès aux cours
     * - Admin : accès direct
     * - Formateur : accès direct
     * - Apprenant : accès uniquement s'il a payé
     */
    if ($user->isAdmin() || $user->isFormateur()) {
        $aPaye = true;
    } else {
        $aPaye = $user->formations()
            ->where('formations.id', $formation->id)
            ->wherePivot('is_paid', true)
            ->exists();
    }

    /**
     * 2. Si apprenant non payé → page de paiement
     */
    if ($user->isApprenant() && !$aPaye) {
        return view('payment.page', compact('formation', 'aPaye'));
    }

    /**
     * 3. Récupérer les cours de la formation
     */
    $cours = $formation->cours()
        ->with('formateur')
        ->get();

    /**
     * 4. Récupérer UNIQUEMENT les apprenants inscrits
     * (exclut admin et formateur)
     */
    $apprenants = $formation->users()
        ->where('role', 'apprenant')
        ->get();

    return view('formations.show', compact(
        'formation',
        'cours',
        'apprenants',
        'aPaye'
    ));
}



    /**
     * Formulaire création pour admin
     */
    public function create()
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return redirect()->route('formations.index')->with('error', 'Accès refusé ❌');
        }

        $formateurs = User::where('role', 'formateur')->get();
        return view('formations.create', compact('formateurs'));
    }

    /**
     * Stocke une formation
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return redirect()->route('formations.index')->with('error', 'Accès refusé ❌');
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'formateur_id' => 'nullable|exists:users,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i|after:heure_debut',
            'prix' => 'nullable|numeric|min:0',
        ]);

        Formation::create($validated);

        return redirect()->route('formations.index')->with('success', 'Formation créée ✅');
    }

    /**
     * Formulaire édition
     */
    public function edit(Formation $formation)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return redirect()->route('formations.index')->with('error', 'Accès refusé ❌');
        }

        $formateurs = User::where('role', 'formateur')->get();
        return view('formations.edit', compact('formation', 'formateurs'));
    }

    /**
     * Met à jour une formation
     */
    public function update(Request $request, Formation $formation)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return redirect()->route('formations.index')->with('error', 'Accès refusé ❌');
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'formateur_id' => 'nullable|exists:users,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i|after:heure_debut',
            'prix' => 'nullable|numeric|min:0',
        ]);

        $formation->update($validated);

        return redirect()->route('formations.index')->with('success', 'Formation mise à jour ✅');
    }

    /**
     * Supprime une formation
     */
    public function destroy(Formation $formation)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return redirect()->route('formations.index')->with('error', 'Accès refusé ❌');
        }

        $formation->delete();

        return redirect()->route('formations.index')->with('success', 'Formation supprimée ✅');
    }
}
