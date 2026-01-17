<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cours;
use App\Models\EmploiDuTemps;
use App\Models\User;
use App\Models\Formation;
use App\Models\QuestionCours;

class FormateurController extends Controller
{
    public function dashboard()
    {
        $formateur = Auth::user();

        if (!$formateur || $formateur->role !== 'formateur') {
            abort(403, 'Accès refusé');
        }

        // 🔹 Uniquement les cours attribués à CE formateur
        $cours = Cours::with('formation')
            ->where('formateur_id', $formateur->id)
            ->orderBy('jour')
            ->orderBy('heure_debut')
            ->get();

        // 🔹 Uniquement la formation principale assignée à CE formateur
        $formation = $formateur->formation_id 
            ? Formation::with(['apprenants' => function($query) use ($formateur) {
                // Filtrer pour ne garder QUE les apprenants qui ont des cours avec CE formateur
                $query->whereHas('formations', function($q) use ($formateur) {
                    $q->where('formations.id', $formateur->formation_id);
                });
            }])->find($formateur->formation_id)
            : null;

        // 🔹 Si le formateur n'a pas de formation_id, on récupère les apprenants via ses cours
        if (!$formation) {
            $formationIds = $cours->pluck('formation_id')->unique();
            $formation = $formationIds->isNotEmpty() 
                ? Formation::with(['apprenants' => function($query) use ($formationIds) {
                    $query->whereHas('formations', function($q) use ($formationIds) {
                        $q->whereIn('formations.id', $formationIds);
                    });
                }])->whereIn('id', $formationIds)->first()
                : null;
        }

        // 🔹 Emploi du temps du formateur
        $emplois = EmploiDuTemps::with('cours.formation')
            ->where('formateur_id', $formateur->id)
            ->orderByRaw(
                "FIELD(jour,'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche')"
            )
            ->get();

        // 🔹 Récupérer UNIQUEMENT les apprenants de CE formateur
        $mesApprenants = User::where('role', 'apprenant')
            ->whereHas('formations', function($query) use ($formateur, $cours) {
                if ($formateur->formation_id) {
                    $query->where('formations.id', $formateur->formation_id);
                } else {
                    $formationIds = $cours->pluck('formation_id')->unique();
                    $query->whereIn('formations.id', $formationIds);
                }
            })
            ->with(['formations' => function($query) use ($formateur, $cours) {
                if ($formateur->formation_id) {
                    $query->where('formations.id', $formateur->formation_id);
                } else {
                    $formationIds = $cours->pluck('formation_id')->unique();
                    $query->whereIn('formations.id', $formationIds);
                }
            }])
            ->get();

        // 🔹 Statistiques personnelles
        $stats = [
            'total_cours' => $cours->count(),
            'formation_titre' => $formation ? $formation->titre : 'Aucune formation assignée',
            'apprenants_inscrits' => $mesApprenants->count(),
        ];

        return view('formateur.dashboard', compact(
            'formateur',
            'cours',
            'formation',
            'emplois',
            'stats',
            'mesApprenants'
        ));
    }

    /**
     * 🆕 Affiche UNIQUEMENT les apprenants inscrits aux formations de CE formateur
     */
    public function mesApprenants()
    {
        $formateur = Auth::user();

        if (!$formateur || $formateur->role !== 'formateur') {
            abort(403, 'Accès refusé');
        }

        // Méthode 1 : Si le formateur a une formation assignée (formation_id)
        if ($formateur->formation_id) {
            $formation = Formation::with('apprenants')->find($formateur->formation_id);
            $apprenants = $formation ? $formation->apprenants : collect();
        } 
        // Méthode 2 : Si plusieurs formations peuvent être liées via les cours
        else {
            $apprenants = User::where('role', 'apprenant')
                ->whereHas('formations', function($query) use ($formateur) {
                    // Récupérer les IDs des formations où ce formateur donne des cours
                    $formationIds = Cours::where('formateur_id', $formateur->id)
                        ->pluck('formation_id')
                        ->unique();
                    
                    $query->whereIn('formations.id', $formationIds);
                })
                ->with(['formations' => function($query) use ($formateur) {
                    // Charger uniquement les formations où ce formateur enseigne
                    $formationIds = Cours::where('formateur_id', $formateur->id)
                        ->pluck('formation_id')
                        ->unique();
                    
                    $query->whereIn('formations.id', $formationIds);
                }])
                ->get();
        }

        return view('formateur.apprenants', compact('apprenants', 'formateur'));
    }

    public function about()
    {
        // Tous les formateurs
        $formateurs = User::where('role', 'formateur')->get();

        // Toutes les formations
        $formations = Formation::all();

        // Informations générales de la plateforme
        $mission = "BTS Formation est une plateforme d'apprentissage en ligne conçue pour fournir des cours de qualité aux étudiants et professionnels. Nous combinons flexibilité, innovation et expertise pour assurer une expérience d'apprentissage optimale.";

        $valeurs = [
            "Qualité de l'enseignement",
            "Accessibilité pour tous",
            "Flexibilité des cours",
            "Suivi personnalisé des apprenants"
        ];

        $partenaires = [
            "Universités partenaires",
            "Experts pédagogiques",
            "Entreprises locales"
        ];

        return view('about', compact('formateurs', 'formations', 'mission', 'valeurs', 'partenaires'));
    }

    // Méthode pour afficher les détails d'un cours
    public function coursDetails($id)
    {
        $formateur = Auth::user();
        
        // Vérifier que ce cours appartient bien au formateur connecté
        $cours = Cours::with('formation', 'formation.apprenants')
            ->where('id', $id)
            ->where('formateur_id', $formateur->id)
            ->firstOrFail();
        
        return view('formateur.cours_details', compact('cours', 'formateur'));
    }

    // Afficher le formulaire de modification
    public function editCours($id)
    {
        $formateur = Auth::user();
        
        // Vérifier que ce cours appartient bien au formateur
        $cours = Cours::with('formation')
            ->where('id', $id)
            ->where('formateur_id', $formateur->id)
            ->firstOrFail();
        
        $formations = Formation::where('is_active', true)->get();
        
        return view('formateur.cours_edit', compact('cours', 'formateur', 'formations'));
    }

    // Mettre à jour le cours
    public function updateCours(Request $request, $id)
    {
        $formateur = Auth::user();
        
        // Vérifier que ce cours appartient bien au formateur
        $cours = Cours::where('id', $id)
            ->where('formateur_id', $formateur->id)
            ->firstOrFail();
        
        $request->validate([
            'titre' => 'required|string|max:255',
            'jour' => 'nullable|string|max:50',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i|after:heure_debut',
            'formation_id' => 'required|exists:formations,id',
            'description' => 'nullable|string',
        ]);
        
        $cours->update([
            'titre' => $request->titre,
            'jour' => $request->jour,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
            'formation_id' => $request->formation_id,
            'description' => $request->description,
        ]);
        
        return redirect()->route('formateur.cours.details', $cours->id)
            ->with('success', 'Cours modifié avec succès !');
    }

    // Voir les questions sur ses cours
    public function questions()
    {
        $formateur = Auth::user();
        
        $questions = QuestionCours::with(['cours', 'apprenant'])
            ->whereHas('cours', function($query) use ($formateur) {
                $query->where('formateur_id', $formateur->id);
            })
            ->latest()
            ->get();
        
        return view('formateur.questions', compact('questions', 'formateur'));
    }

    // Répondre à une question
    public function repondreQuestion(Request $request, $id)
    {
        $formateur = Auth::user();
        
        $question = QuestionCours::with('cours')->findOrFail($id);
        
        // Vérifier que ce cours appartient au formateur
        if ($question->cours->formateur_id !== $formateur->id) {
            abort(403, 'Accès refusé');
        }
        
        $request->validate([
            'reponse' => 'required|string|min:10|max:2000',
        ]);
        
        $question->update([
            'reponse' => $request->reponse,
            'formateur_id' => $formateur->id,
            'repondu_at' => now(),
        ]);
        
        return back()->with('success', 'Réponse envoyée avec succès !');
    }
}