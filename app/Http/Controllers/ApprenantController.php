<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Formation;
use App\Models\Cours;
use App\Models\QuestionCours;

class ApprenantController extends Controller
{
      public function index()
    {
        $user = Auth::user();
        
        if ($user->isFormateur()) {
            // Le formateur ne voit que les apprenants inscrits à SES formations
            $apprenants = User::apprenants()
                ->whereHas('inscriptions.formation', function($query) use ($user) {
                    $query->where('formateur_id', $user->id);
                })
                ->with(['inscriptions.formation'])
                ->get();
        } 
        elseif ($user->isAdmin()) {
            // L'admin voit TOUS les apprenants
            $apprenants = User::apprenants()
                ->with(['inscriptions.formation'])
                ->get();
        } 
        else {
            abort(403, "Accès interdit");
        }
        
        return view('apprenants.index', compact('apprenants'));
    }

    /**
     * Afficher les détails d'un apprenant
     */
    public function show($id)
    {
         $cours = Cours::with([
        'formation',
        'formateur',
        'ressources' => function($query) {
            $query->orderBy('ordre')->orderBy('created_at');
        }
    ])->findOrFail($id);
        $user = Auth::user();
        $apprenant = User::apprenants()->with(['inscriptions.formation'])->findOrFail($id);

        // Vérifier les permissions
        if ($user->isFormateur()) {
            // Le formateur ne peut voir que les apprenants de ses formations
            $hasAccess = $apprenant->inscriptions()
                ->whereHas('formation', function($query) use ($user) {
                    $query->where('formateur_id', $user->id);
                })
                ->exists();
            
            if (!$hasAccess) {
                abort(403, "Vous n'avez pas accès à cet apprenant.");
            }
        }

        return view('apprenants.show', compact('apprenant'));
    }
    // Dashboard de l'apprenant
    public function dashboard()
    {
        $user = Auth::user();

        // Récupérer toutes les formations de l'apprenant
        $formations = $user->formations()->with('cours')->get();

        // Récupérer uniquement les formations payées
        $paiements = $user->formations()->wherePivot('is_paid', true)->get();

        return view('apprenant.dashboard', compact('formations', 'paiements'));
    }

    // Vérifie si l'apprenant peut accéder à une formation ou à un cours
    public function accessCours($coursId)
    {
        $user = Auth::user();

        $cours = Cours::with('formation')->findOrFail($coursId);

        // Vérifie si l'apprenant a payé cette formation
        $hasPaid = $user->formations()
            ->wherePivot('is_paid', true)
            ->where('formation_id', $cours->formation_id)
            ->exists();

        if (!$hasPaid) {
            return redirect()->route('payment.page', $cours->formation_id)
                ->with('error', 'Vous devez payer pour accéder à ce cours 🔒');
        }

        return view('cours.show', compact('cours'));
    }

    // 👇 NOUVELLES MÉTHODES

    // Liste des cours disponibles pour l'apprenant
    public function mesCours()
    {
        $apprenant = Auth::user();

        // Récupérer toutes les formations auxquelles l'apprenant est inscrit ET a payé
        $formations = $apprenant->formations()->wherePivot('is_paid', true)->get();

        // Récupérer tous les cours de ces formations
        $cours = Cours::with(['formation', 'formateur'])
            ->whereIn('formation_id', $formations->pluck('id'))
            ->orderBy('jour')
            ->orderBy('heure_debut')
            ->get();

        return view('cours.index', compact('cours', 'formations', 'apprenant'));
    }

    // Afficher le détail d'un cours avec contenu et Q&A
    public function showCours($id)
    {
        $apprenant = Auth::user();

        $cours = Cours::with(['formation', 'formateur', 'questions.apprenant', 'questions.formateur'])
            ->findOrFail($id);

        // Vérifier que l'apprenant est inscrit à cette formation ET a payé
        $estInscrit = $apprenant->formations()
            ->where('formation_id', $cours->formation_id)
            ->wherePivot('is_paid', true)
            ->exists();

        if (!$estInscrit) {
            return redirect()->route('payment.page', $cours->formation_id)
                ->with('error', 'Vous devez payer pour accéder à ce cours 🔒');
        }

        // Récupérer les questions publiques + les questions de l'apprenant (même privées)
        $questions = $cours->questions()
            ->where(function($query) use ($apprenant) {
                $query->where('is_public', true)
                      ->orWhere('apprenant_id', $apprenant->id);
            })
            ->with(['apprenant', 'formateur'])
            ->latest()
            ->get();

        return view('cours.show', compact('cours', 'apprenant', 'questions'));
    }

    // Télécharger un support de cours
    public function telechargerSupport($id)
    {
        $apprenant = Auth::user();
        $cours = Cours::findOrFail($id);

        // Vérifier que l'apprenant est inscrit ET a payé
        $estInscrit = $apprenant->formations()
            ->where('formation_id', $cours->formation_id)
            ->wherePivot('is_paid', true)
            ->exists();

        if (!$estInscrit) {
            abort(403, 'Accès refusé. Vous devez payer pour accéder à ce contenu.');
        }

        if (!$cours->support_path || !Storage::disk('public')->exists($cours->support_path)) {
            abort(404, 'Aucun support disponible pour ce cours.');
        }

        return Storage::disk('public')->download($cours->support_path);
    }

    // Poser une question sur un cours
    public function poserQuestion(Request $request, $id)
    {
        $apprenant = Auth::user();
        $cours = Cours::findOrFail($id);

        // Vérifier que l'apprenant est inscrit ET a payé
        $estInscrit = $apprenant->formations()
            ->where('formation_id', $cours->formation_id)
            ->wherePivot('is_paid', true)
            ->exists();

        if (!$estInscrit) {
            abort(403, 'Accès refusé.');
        }

        $request->validate([
            'question' => 'required|string|min:10|max:1000',
            'is_public' => 'nullable|boolean',
        ]);

        QuestionCours::create([
            'cours_id' => $cours->id,
            'apprenant_id' => $apprenant->id,
            'question' => $request->question,
            'is_public' => $request->has('is_public') ? true : false,
        ]);

        return back()->with('success', 'Votre question a été envoyée au formateur !');
    }


}