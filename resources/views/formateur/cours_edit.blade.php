@extends('layouts.app')

@section('title', 'Modifier le cours')

@section('content')
<div class="formateur-page">

    <div class="page-header">
        <a href="{{ route('formateur.cours.details', $cours->id) }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Retour
        </a>
        <h1>Modifier le cours</h1>
    </div>

    @if(session('success'))
        <div class="formateur-alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="formateur-alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="formateur-section">
        <div class="form-card">
            <form method="POST" action="{{ route('formateur.cours.update', $cours->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="titre">
                        <i class="fa-solid fa-book"></i> Titre du cours *
                    </label>
                    <input type="text" 
                           id="titre" 
                           name="titre" 
                           class="form-control" 
                           value="{{ old('titre', $cours->titre) }}" 
                           required>
                </div>

                <div class="form-group">
                    <label for="formation_id">
                        <i class="fa-solid fa-graduation-cap"></i> Formation *
                    </label>
                    <select id="formation_id" name="formation_id" class="form-control" required>
                        <option value="">-- Choisir une formation --</option>
                        @foreach($formations as $formation)
                            <option value="{{ $formation->id }}" 
                                    {{ old('formation_id', $cours->formation_id) == $formation->id ? 'selected' : '' }}>
                                {{ $formation->titre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jour">
                            <i class="fa-solid fa-calendar"></i> Jour de la semaine
                        </label>
                        <select id="jour" name="jour" class="form-control">
                            <option value="">-- Choisir un jour --</option>
                            @foreach(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'] as $jour)
                                <option value="{{ $jour }}" 
                                        {{ old('jour', $cours->jour) == $jour ? 'selected' : '' }}>
                                    {{ $jour }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="heure_debut">
                            <i class="fa-solid fa-clock"></i> Heure de début
                        </label>
                        <input type="time" 
                               id="heure_debut" 
                               name="heure_debut" 
                               class="form-control" 
                               value="{{ old('heure_debut', $cours->heure_debut) }}">
                    </div>

                    <div class="form-group">
                        <label for="heure_fin">
                            <i class="fa-solid fa-clock"></i> Heure de fin
                        </label>
                        <input type="time" 
                               id="heure_fin" 
                               name="heure_fin" 
                               class="form-control" 
                               value="{{ old('heure_fin', $cours->heure_fin) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">
                        <i class="fa-solid fa-align-left"></i> Description
                    </label>
                    <textarea id="description" 
                              name="description" 
                              class="form-control" 
                              rows="5" 
                              placeholder="Description du cours (optionnel)">{{ old('description', $cours->description) }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Enregistrer les modifications
                    </button>
                    <a href="{{ route('formateur.cours.details', $cours->id) }}" class="btn btn-secondary">
                        <i class="fa-solid fa-times"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </section>

</div>

<style>
.form-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.form-group label i {
    color: #667eea;
    margin-right: 5px;
}

.form-control {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

textarea.form-control {
    resize: vertical;
}
</style>
@endsection