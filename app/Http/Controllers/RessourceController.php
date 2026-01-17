<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ressource;
use App\Models\Cours;

class RessourceController extends Controller
{
    public function edit($id)
    {
        $ressource = Ressource::findOrFail($id);
        $cours = $ressource->cours;
        $user = Auth::user();

        if ($user->isFormateur() && $cours->formateur_id != $user->id) {
            abort(403, "Vous n'avez pas accès à cette ressource.");
        }

        return view('ressources.edit', compact('ressource', 'cours'));
    }

    public function update(Request $request, $id)
    {
        $ressource = Ressource::findOrFail($id);
        $user = Auth::user();

        if ($user->isFormateur() && $ressource->cours->formateur_id != $user->id) {
            abort(403, "Vous n'avez pas accès à cette ressource.");
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:pdf,video,autre',
            'fichier' => 'nullable|file|mimes:pdf,mp4,avi,mov,wmv|max:204800', // 200 Mo max
            'est_gratuit' => 'nullable|boolean',
            'ordre' => 'nullable|integer',
        ]);

        // Upload fichier si fourni (on ne supprime pas l'ancien)
        if ($request->hasFile('fichier')) {
            $file = $request->file('fichier');
            $path = $file->store('ressources/' . $ressource->cours_id, 'public');

            $ressource->fichier = $path;
            $ressource->nom_original = $file->getClientOriginalName();
            $ressource->taille = round($file->getSize() / 1024);
        }

        $ressource->titre = $validated['titre'];
        $ressource->description = $validated['description'] ?? null;
        $ressource->type = $validated['type'];
        $ressource->est_gratuit = $request->has('est_gratuit');
        $ressource->ordre = $validated['ordre'] ?? 0;
        $ressource->save();

        return redirect()->route('coursFormation.show', $ressource->cours_id)
            ->with('success', 'Ressource modifiée avec succès !');
    }

    public function create($cours_id)
    {
        $cours = Cours::with('ressources')->findOrFail($cours_id);
        $user = Auth::user();

        if ($user->isFormateur() && $cours->formateur_id != $user->id) {
            abort(403, "Vous n'avez pas accès à ce cours.");
        }

        return view('ressources.create', compact('cours'));
    }

    public function store(Request $request, $cours_id)
    {
        $cours = Cours::with('ressources')->findOrFail($cours_id);
        $user = Auth::user();

        if ($user->isFormateur() && $cours->formateur_id != $user->id) {
            abort(403, "Vous n'avez pas accès à ce cours.");
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:pdf,video,autre',
            'fichier' => 'required|file|mimes:pdf,mp4,avi,mov,wmv|max:204800', // 200 Mo max
            'est_gratuit' => 'nullable|boolean',
            'ordre' => 'nullable|integer',
        ]);

        $file = $request->file('fichier');
        $path = $file->store('ressources/' . $cours->id, 'public');

        // Calcul automatique de l'ordre si non fourni
        $ordre = $validated['ordre'] ?? (($cours->ressources) ? $cours->ressources->count() + 1 : 1);

        Ressource::create([
            'cours_id'     => $cours->id,
            'titre'        => $validated['titre'],
            'description'  => $validated['description'] ?? null,
            'type'         => $validated['type'],
            'fichier'      => $path,
            'nom_original' => $file->getClientOriginalName(),
            'taille'       => round($file->getSize() / 1024),
            'est_gratuit'  => $request->has('est_gratuit'),
            'ordre'        => $ordre,
        ]);

        return redirect()
            ->route('coursFormation.show', $cours->id)
            ->with('success', 'Ressource ajoutée avec succès');
    }
    public function download($id)
{
    $ressource = Ressource::findOrFail($id);

    // Vérifier que l'utilisateur a le droit de télécharger
    $user = auth()->user();
    if ($user->isFormateur() && $ressource->cours->formateur_id != $user->id) {
        abort(403, "Vous n'avez pas accès à cette ressource.");
    }

    // Vérifier si le fichier existe
    if (!\Storage::disk('public')->exists($ressource->fichier)) {
        abort(404, "Fichier introuvable.");
    }

    // Télécharger le fichier
    return response()->download(storage_path('app/public/' . $ressource->fichier), $ressource->nom_original);
}

}
