<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;
use App\Models\Formation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CoursController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Liste des cours selon le rôle
     */
public function index()
{
    $user = auth()->user();

    if ($user->isAdmin()) {
        // Admin : voir tous les cours
        $cours = Cours::all();
        $formations = Formation::all();
        return view('cours.index', compact('cours', 'formations'));
    }

    if ($user->isFormateur()) {
        // Formateur : voir uniquement ses cours
        $cours = Cours::where('formateur_id', $user->id)->get();
        $formations = Formation::whereIn('id', $cours->pluck('formation_id'))->get();
        return view('cours.index', compact('cours', 'formations'));
        // Note : utiliser une vue spécifique pour les formateurs
    }

    if ($user->isApprenant()) {
        // Apprenant : seulement les cours des formations payées
        $formationsIds = $user->formations()->wherePivot('is_paid', 1)->pluck('formation_id');
        $cours = Cours::whereIn('formation_id', $formationsIds)->get();
        $formations = Formation::whereIn('id', $cours->pluck('formation_id'))->get();
        return view('cours.index', compact('cours', 'formations'));
    }

    abort(403);
}


    
    
public function showByFormation($formationId)
{
    $user = auth()->user();

    // Formation sélectionnée
    $formation = Formation::with('cours.formateur')->findOrFail($formationId);

    // ✅ TOUTES les formations (OBLIGATOIRE pour la vue)
    $formations = Formation::all();

    // Vérification paiement
    $aPaye = true;

    if ($user->isApprenant()) {
        $aPaye = $user->formations()
            ->where('formation_id', $formation->id)
            ->wherePivot('is_paid', true)
            ->exists();

        if (!$aPaye) {
            return redirect()->route('formations.index')
                ->with('error', 'Vous devez payer cette formation pour accéder aux cours.');
        }
    }

    // Cours de la formation
    $cours = $formation->cours;

    return view('cours.index', [
        'formation'  => $formation,
        'formations' => $formations,
        'cours'      => $cours,
        'aPaye'      => $aPaye,
    ]);
}



    /**
     * Affiche un cours
     */
 public function show(Cours $cours)
{
    $user = auth()->user();

    // 🔹 Vérifier les droits d'accès
    if ($user->role === 'apprenant') {
        // Vérifie si l'apprenant a payé la formation du cours
        $aPaye = $user->formations()
                      ->where('formation_id', $cours->formation_id)
                      ->wherePivot('is_paid', 1)
                      ->exists();

        if (!$aPaye) {
            return redirect()->route('acces.refuse');
        }
    } else {
        // Admin et Formateur ont accès
        $aPaye = true;
    }

    // 🔹 Récupérer les questions du cours avec l'apprenant
    $questions = $cours->questions()
                       ->with('apprenant')
                       ->orderBy('created_at', 'desc')
                       ->get();

    // 🔹 Retourner la vue avec toutes les données
    return view('cours.show', compact('cours', 'questions', 'aPaye'));
}



    /**
     * Formulaire création
     */
    public function create()
    {
        $user = Auth::user();

        if (!($user->isAdmin() || $user->isFormateur())) {
            return redirect()->route('cours.index')->with('error', 'Accès refusé ❌');
        }

        $formations = Formation::all();
        $formateurs = $user->isAdmin() ? User::where('role', 'formateur')->get() : null;

        return view('cours.create', compact('formations', 'formateurs'));
    }

    /**
     * Stocke un cours
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!($user->isAdmin() || $user->isFormateur())) {
            return redirect()->route('cours.index')->with('error', 'Accès refusé ❌');
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'formation_id' => 'required|exists:formations,id',
            'formateur_id' => 'nullable|exists:users,id',
            'jour' => 'nullable|string|max:50',
            'date' => 'nullable|date',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i',
            'support_type' => 'nullable|in:pdf,video',
            'support_file' => 'nullable|file|max:51200',
        ]);

        // Gestion du fichier
        if ($request->hasFile('support_file')) {
            $file = $request->file('support_file');
            $path = $file->store('supports', 'public');
            $validated['support_path'] = $path;
            $validated['support_type'] = $request->support_type ?? $file->getClientOriginalExtension();
            $validated['support_size'] = $file->getSize();
        }

        // Attribution du formateur
        if ($user->isFormateur()) {
            $validated['formateur_id'] = $user->id;
        } elseif ($user->isAdmin()) {
            if (!$request->formateur_id) {
                return redirect()->back()->with('error', 'Vous devez attribuer un formateur.');
            }
            $validated['formateur_id'] = $request->formateur_id;
        }

        Cours::create($validated);

        return redirect()->route('cours.index')->with('success', 'Cours créé avec succès ✅');
    }

    /**
     * Formulaire édition
     */
    public function edit(Cours $cours)
    {
        $user = Auth::user();

        if (!($user->isAdmin() || ($user->isFormateur() && $cours->formateur_id === $user->id))) {
            return redirect()->route('cours.index')->with('error', 'Accès refusé ❌');
        }

        $formations = Formation::all();
        $formateurs = $user->isAdmin() ? User::where('role', 'formateur')->get() : null;

        return view('cours.edit', compact('cours', 'formations', 'formateurs'));
    }

    /**
     * Met à jour un cours
     */
    public function update(Request $request, Cours $cours)
    {
        $user = Auth::user();

        if (!($user->isAdmin() || ($user->isFormateur() && $cours->formateur_id === $user->id))) {
            return redirect()->route('cours.index')->with('error', 'Accès refusé ❌');
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'formation_id' => 'required|exists:formations,id',
            'formateur_id' => 'nullable|exists:users,id',
            'jour' => 'nullable|string|max:50',
            'date' => 'nullable|date',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i',
            'support_type' => 'nullable|in:pdf,video',
            'support_file' => 'nullable|file|max:51200',
        ]);

        // Gestion fichier
        if ($request->hasFile('support_file')) {
            if ($cours->support_path) Storage::disk('public')->delete($cours->support_path);
            $file = $request->file('support_file');
            $path = $file->store('supports', 'public');
            $validated['support_path'] = $path;
            $validated['support_type'] = $request->support_type ?? $file->getClientOriginalExtension();
            $validated['support_size'] = $file->getSize();
        }

        // Admin peut réattribuer le cours
        if ($user->isAdmin() && $request->formateur_id) {
            $validated['formateur_id'] = $request->formateur_id;
        }

        $cours->update($validated);

        return redirect()->route('cours.index')->with('success', 'Cours mis à jour ✅');
    }

    /**
     * Supprime un cours
     */
    public function destroy(Cours $cours)
    {
        $user = Auth::user();

        if (!($user->isAdmin() || ($user->isFormateur() && $cours->formateur_id === $user->id))) {
            return redirect()->route('cours.index')->with('error', 'Accès refusé ❌');
        }

        if ($cours->support_path) Storage::disk('public')->delete($cours->support_path);

        $cours->delete();

        return redirect()->route('cours.index')->with('success', 'Cours supprimé ✅');
    }
    public function mesCours()
{
    $user = auth()->user();

    // 🔒 Sécurité : seuls les apprenants
    if (!$user->isApprenant()) {
        abort(403, 'Cette page est réservée aux apprenants');
    }

    $cours = $user->formations()
        ->wherePivot('is_paid', true)
        ->with('cours')
        ->get()
        ->pluck('cours')
        ->flatten();

    return view('cours.mes_cours', compact('cours'));
}

}
