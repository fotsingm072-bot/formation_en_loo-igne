@extends('layouts.app')

@section('title', 'Créer un Cours')

@section('content')
<div class="container">
    <h1>Créer un cours</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cours.store') }}" method="POST">
        @csrf

        <div>
            <label for="titre">Titre du cours</label>
            <input type="text" id="titre" name="titre" value="{{ old('titre') }}" required>
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="formation_id">Formation associée</label>
            <select id="formation_id" name="formation_id" required>
                @foreach($formations as $formation)
                    <option value="{{ $formation->id }}" {{ old('formation_id') == $formation->id ? 'selected' : '' }}>
                        {{ $formation->titre }}
                    </option>
                @endforeach
            </select>
        </div>
<div>
    <label for="matiere_id">Matière</label>
    <select id="matiere_id" name="matiere_id" required>
        <option value="">-- Choisir une matière --</option>
        @foreach($matieres as $matiere)
            <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                {{ $matiere->nom }}
            </option>
        @endforeach
    </select>
</div>

        <div>
            <label for="jour">Jour</label>
            <input type="text" id="jour" name="jour" value="{{ old('jour') }}" required>
        </div>

        <div>
            <label for="heure_debut">Heure de début</label>
            <input type="time" id="heure_debut" name="heure_debut" value="{{ old('heure_debut') }}" required>
        </div>

        <div>
            <label for="heure_fin">Heure de fin</label>
            <input type="time" id="heure_fin" name="heure_fin" value="{{ old('heure_fin') }}" required>
        </div>

        <div>
            <label for="statut">Statut</label>
            <select id="statut" name="statut" required>
                <option value="programmé" {{ old('statut') == 'programmé' ? 'selected' : '' }}>Programmé</option>
                <option value="en_cours" {{ old('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                <option value="terminé" {{ old('statut') == 'terminé' ? 'selected' : '' }}>Terminé</option>
            </select>
        </div>

        <button type="submit">Créer le cours</button>
    </form>
</div>
@endsection
