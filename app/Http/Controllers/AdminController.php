<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Formation;
use App\Models\Cours;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // 🔹 Dashboard admin
    public function index()
    {
        $user = Auth::user();
        if (!$user || strtolower($user->role) !== 'admin') {
            return redirect()->route('login')->with('error', 'Accès refusé.');
        }

        $users = User::all();
        $formateurs = User::where('role', 'formateur')->with('cours.formation')->get();
        $apprenants = User::where('role', 'apprenant')->with('paiements')->get();
        $formations = Formation::all();

        return view('admin.dashboard', compact('users', 'formateurs', 'apprenants', 'formations'));
    }

    // 🔹 Assigner formation et spécialité
 public function assignFormateur(Request $request, $id)
{
    $formateur = User::where('role', 'formateur')->findOrFail($id);

    $request->validate([
        'specialite' => 'nullable|string|max:255',
        'formation_id' => 'nullable|exists:formations,id',
        'photo' => 'nullable|string|max:255',
    ]);

    // Mise à jour du formateur
    $formateur->update([
        'specialite' => $request->specialite,
        'formation_id' => $request->formation_id,
        'photo' => $request->photo,
    ]);

    // Si une formation est assignée, mettre à jour le formateur_id de la formation
    if ($request->formation_id) {
        $formation = Formation::find($request->formation_id);
        if ($formation) {
            $formation->update(['formateur_id' => $formateur->id]);
        }
    }

    return back()->with('success', 'Formateur mis à jour avec succès !');
}

    // 🔹 Supprimer un formateur
    public function deleteFormateur($id)
    {
        $formateur = User::where('role', 'formateur')->findOrFail($id);
        $formateur->cours()->delete();
        $formateur->delete();

        return back()->with('success', 'Formateur supprimé avec succès !');
    }

    // 🔹 Gestion Apprenants
    public function updateApprenant(Request $request, $id)
    {
        $apprenant = User::where('role', 'apprenant')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $apprenant->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Apprenant modifié avec succès !');
    }

    public function deleteApprenant($id)
    {
        $apprenant = User::where('role', 'apprenant')->findOrFail($id);
        $apprenant->delete();

        return back()->with('success', 'Apprenant supprimé avec succès !');
    }

    // 🔹 Gestion Cours (CRUD)
    public function storeCours(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'titre' => 'required|string|max:255',
            'jour' => 'required|string|max:50',
            'heure_debut' => 'required',
            'heure_fin' => 'required|after:heure_debut',
            'formation_id' => 'required|exists:formations,id',
            // formateur_id est optionnel si l'utilisateur est formateur
        ]);

        if ($user->role === 'formateur') {
            $formateur_id = $user->id; // formateur connecté
        } else {
            $request->validate([
                'formateur_id' => 'required|exists:users,id',
            ]);
            $formateur_id = $request->formateur_id;
        }

        Cours::create([
            'titre' => $request->titre,
            'jour' => $request->jour,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
            'formation_id' => $request->formation_id,
            'formateur_id' => $formateur_id,
        ]);

        return back()->with('success', 'Cours attribué au formateur avec succès !');
    }

    public function editCours($id)
    {
        $cours = Cours::findOrFail($id);
        $formations = Formation::all();
        $formateurs = User::where('role', 'formateur')->get();

        return view('admin.cours_edit', compact('cours', 'formations', 'formateurs'));
    }

    public function updateCours(Request $request, $id)
    {
        $cours = Cours::findOrFail($id);

        $request->validate([
            'titre' => 'required|string|max:255',
            'jour' => 'nullable|string|max:255',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i|after:heure_debut',
            'formation_id' => 'required|exists:formations,id',
            'formateur_id' => 'required|exists:users,id',
        ]);

        $cours->update([
            'titre' => $request->titre,
            'jour' => $request->jour,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
            'formation_id' => $request->formation_id,
            'formateur_id' => $request->formateur_id,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Le cours a été mis à jour avec succès !');
    }

    public function destroyCours($id)
    {
        $cours = Cours::findOrFail($id);
        $cours->delete();

        return back()->with('success', 'Cours supprimé avec succès !');
    }

    // 🔹 Envoi manuel de notifications
    public function envoyerNotification(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'type' => 'required|string',
            'message' => 'required|string',
        ]);

        if ($request->user_id) {
            Notification::create([
                'user_id' => $request->user_id,
                'type' => $request->type,
                'message' => $request->message,
            ]);
        } else {
            foreach (User::all() as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => $request->type,
                    'message' => $request->message,
                ]);
            }
        }

        return back()->with('success', 'Notification envoyée !');
    }

    // 🔹 Notification démarrage
    public function notifyCourseStart(Cours $cours)
    {
        $message = "Le cours '{$cours->titre}' commence maintenant !";

        Notification::create([
            'user_id' => $cours->formateur_id,
            'type' => 'demarrage',
            'message' => $message,
        ]);

        $apprenants = $cours->formation->apprenants ?? [];
        foreach ($apprenants as $apprenant) {
            Notification::create([
                'user_id' => $apprenant->id,
                'type' => 'demarrage',
                'message' => $message,
            ]);
        }

        return back()->with('success', 'Notification de démarrage envoyée à tous les participants ✅');
    }

    // 🔹 Notification fin
    public function notifyCourseEnd(Cours $cours)
    {
        $message = "Le cours '{$cours->titre}' est terminé.";

        Notification::create([
            'user_id' => $cours->formateur_id,
            'type' => 'fin',
            'message' => $message,
        ]);

        $apprenants = $cours->formation->apprenants ?? [];
        foreach ($apprenants as $apprenant) {
            Notification::create([
                'user_id' => $apprenant->id,
                'type' => 'fin',
                'message' => $message,
            ]);
        }

        return back()->with('success', 'Notification de fin envoyée à tous les participants ✅');
    }
}
 