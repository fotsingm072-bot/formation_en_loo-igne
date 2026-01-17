@extends('layouts.app')

@section('title', 'Cours du Formateur')

@section('content')
<div class="container mt-4">
    <h1>Cours pour {{ $formateur->name }}</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <!-- AJOUTER UN COURS -->
    <form action="{{ route('admin.formateur.cours.store', $formateur->id) }}" method="POST">
        @csrf
        <div>
            <label>Titre :</label>
            <input type="text" name="titre" required>
        </div>
        <div>
            <label>Description :</label>
            <textarea name="description"></textarea>
        </div>
        <div>
            <label>Formation :</label>
            <select name="formation_id" required>
                <option value="">-- Choisir --</option>
                @foreach($formations as $formation)
                    <option value="{{ $formation->id }}">{{ $formation->titre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Heure début :</label>
            <input type="time" name="heure_debut">
        </div>
        <div>
            <label>Heure fin :</label>
            <input type="time" name="heure_fin">
        </div>
        <button type="submit">Ajouter le cours</button>
    </form>

    <hr>

    <!-- LISTE DES COURS EXISTANTS -->
    <h3>Liste des cours</h3>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Formation</th>
                <th>Horaire</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($formateur->cours as $cours)
            <tr>
                <td>{{ $cours->titre }}</td>
                <td>{{ $cours->formation->titre ?? 'Aucune' }}</td>
                <td>
                    {{ $cours->heure_debut ?? '--' }} - {{ $cours->heure_fin ?? '--' }}
                </td>
                <td>
                    <a href="{{ route('admin.cours.edit', $cours->id) }}">✏️ Éditer</a>
                    <form action="{{ route('admin.cours.destroy', $cours->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer ce cours ?')">🗑️ Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
