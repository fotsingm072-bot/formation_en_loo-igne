<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;
use App\Models\Formation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CoursFormationController extends Controller
{
  public function __construct()
    {
        $this->middleware('auth');

        // 🔐 Vérification du rôle DIRECTEMENT ICI
        $this->middleware(function ($request, $next) {
            $user = Auth::user();

            if (!in_array($user->role, ['admin', 'formateur'])) {
                abort(403, 'Accès refusé');
            }

            return $next($request);
        });
    }
    

    /**
     * Liste tous les cours pour le formateur ou l'admin
     */
       public function create()
    {
        $user = Auth::user();

        if ($user->isFormateur()) {
            // Formateur : seulement ses propres formations
            $formations = Formation::where('formateur_id', $user->id)->get();
        } else if ($user->isAdmin()) {
            // Admin : toutes les formations
            $formations = Formation::all();
        } else {
            abort(403, "Accès interdit");
        }

        return view('coursFormation.create', compact('formations'));
    }

    /**
     * Stocke le cours dans la base de données
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'formation_id' => 'required|exists:formations,id',
            'jour' => 'nullable|string',
            'heure_debut' => 'nullable',
            'heure_fin' => 'nullable',
        ]);

        $user = Auth::user();

        $cours = new Cours();
        $cours->titre = $request->titre;
        $cours->description = $request->description;
        $cours->formation_id = $request->formation_id;

        // Attribution du formateur
        if ($user->isFormateur()) {
            $cours->formateur_id = $user->id;
        } else if ($user->isAdmin()) {
            // Admin peut définir un formateur ou laisser vide
            $cours->formateur_id = $request->formateur_id ?? null;
        }

        $cours->jour = $request->jour;
        $cours->heure_debut = $request->heure_debut;
        $cours->heure_fin = $request->heure_fin;

        $cours->save();

        return redirect()->route('coursFormation.index')
                         ->with('success', 'Cours créé avec succès.');
    }

    /**
     * Liste tous les cours
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isFormateur()) {
            $cours = Cours::where('formateur_id', $user->id)
                          ->with('formation')
                          ->get();
        } else if ($user->isAdmin()) {
            $cours = Cours::with('formation')->get();
        } else {
            abort(403, "Accès interdit");
        }

        return view('coursFormation.index', compact('cours'));
    }

    /**
     * Affiche un cours
     */
   public function show($id)
{
    $cours = Cours::with('formation')->findOrFail($id);
    $user = Auth::user();

    // Vérifier les permissions
    if ($user->isFormateur() && $cours->formateur_id != $user->id) {
        abort(403, "Vous n'avez pas accès à ce cours.");
    }

    if (!$user->isAdmin() && !$user->isFormateur()) {
        abort(403, "Accès interdit");
    }

    return view('coursFormation.show', compact('cours'));
}

public function edit($id)
{
    $cours = Cours::findOrFail($id);
    $user = Auth::user();

    // Vérifier les permissions
    if ($user->isFormateur() && $cours->formateur_id != $user->id) {
        abort(403, "Vous ne pouvez pas modifier ce cours.");
    }

    if (!$user->isAdmin() && !$user->isFormateur()) {
        abort(403, "Accès interdit");
    }

    // Charger les formations pour le formulaire
    $formations = Formation::all();

    return view('coursFormation.edit', compact('cours', 'formations'));
}

public function update(Request $request, $id)
{
    $cours = Cours::findOrFail($id);
    $user = Auth::user();

    // Vérifier les permissions
    if ($user->isFormateur() && $cours->formateur_id != $user->id) {
        abort(403, "Vous ne pouvez pas modifier ce cours.");
    }

    if (!$user->isAdmin() && !$user->isFormateur()) {
        abort(403, "Accès interdit");
    }

    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'nullable|string',
        'formation_id' => 'required|exists:formations,id',
        'duree' => 'nullable|string|max:50',
        'ordre' => 'nullable|integer',
        'statut' => 'required|in:actif,inactif,brouillon',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Gérer l'upload d'image si présente
    if ($request->hasFile('image')) {
        // Supprimer l'ancienne image si elle existe
        if ($cours->image) {
            Storage::delete('public/' . $cours->image);
        }
        $validated['image'] = $request->file('image')->store('cours_images', 'public');
    }

    $cours->update($validated);

    return redirect()->route('coursFormation.index')
        ->with('success', 'Cours modifié avec succès !');
}

public function destroy($id)
{
    $cours = Cours::findOrFail($id);
    $user = Auth::user();

    // Vérifier les permissions
    if ($user->isFormateur() && $cours->formateur_id != $user->id) {
        abort(403, "Vous ne pouvez pas supprimer ce cours.");
    }

    if (!$user->isAdmin() && !$user->isFormateur()) {
        abort(403, "Accès interdit");
    }

    // Supprimer l'image si elle existe


    $cours->delete();

    return redirect()->route('coursFormation.index')
        ->with('success', 'Cours supprimé avec succès !');
}
}
