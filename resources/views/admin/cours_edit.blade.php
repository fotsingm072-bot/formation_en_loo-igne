@extends('layouts.app')

@section('title', 'Modifier le Cours')

@section('content')
<div class="course-edit container">

    <!-- Titre -->
    <div class="course-edit__header">
        <h1 class="course-edit__title">Modifier le cours</h1>
    </div>

    <!-- Messages -->
    <div class="course-edit__messages">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="course-edit__errors">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Formulaire -->
    <div class="course-edit__form-wrapper">
        <form method="POST" action="{{ route('admin.cours.update', $cours->id) }}" class="course-edit__form">
            @csrf
            @method('PUT')

            <!-- Titre -->
            <div class="form-group course-edit__group">
                <label class="form-label">Titre du cours</label>
                <input
                    type="text"
                    name="titre"
                    class="form-control"
                    value="{{ old('titre', $cours->titre) }}"
                    required
                >
            </div>

            <!-- Jour -->
            <div class="form-group course-edit__group">
                <label class="form-label">Jour</label>
                <input
                    type="text"
                    name="jour"
                    class="form-control"
                    value="{{ old('jour', $cours->jour) }}"
                    required
                >
            </div>

            <!-- Heures -->
            <div class="course-edit__row">
                <div class="form-group course-edit__group">
                    <label class="form-label">Heure début</label>
                    <input
                        type="time"
                        name="heure_debut"
                        class="form-control"
                        value="{{ old('heure_debut', \Carbon\Carbon::parse($cours->heure_debut)->format('H:i')) }}"
                        required
                    >
                </div>

                <div class="form-group course-edit__group">
                    <label class="form-label">Heure fin</label>
                    <input
                        type="time"
                        name="heure_fin"
                        class="form-control"
                        value="{{ old('heure_fin', \Carbon\Carbon::parse($cours->heure_fin)->format('H:i')) }}"
                        required
                    >
                </div>
            </div>

            <!-- Formation -->
            <div class="form-group course-edit__group">
                <label class="form-label">Formation</label>
                <select name="formation_id" class="form-select" required>
                    <option value="">-- Choisir une formation --</option>
                    @foreach($formations as $formation)
                        <option value="{{ $formation->id }}"
                            @selected(old('formation_id', $cours->formation_id) == $formation->id)>
                            {{ $formation->titre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Formateur -->
            <div class="form-group course-edit__group">
                <label class="form-label">Formateur</label>
                <select name="formateur_id" class="form-select" required>
                    <option value="">-- Choisir un formateur --</option>
                    @foreach($formateurs as $formateur)
                        <option value="{{ $formateur->id }}"
                            @selected(old('formateur_id', $cours->formateur_id) == $formateur->id)>
                            {{ $formateur->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Boutons -->
            <div class="course-edit__actions">
                <button type="submit" class="btn btn-success">
                    Mettre à jour le cours
                </button>

                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    Retour
                </a>
            </div>

        </form>
    </div>

</div>
@endsection
