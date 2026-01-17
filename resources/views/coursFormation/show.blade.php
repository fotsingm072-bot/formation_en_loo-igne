@extends('layouts.app')

@section('title', $cours->titre)

@section('content')
<div class="container mt-4">
    <h1><i class="fa-solid fa-book-open"></i> {{ $cours->titre }}</h1>

    <p><i class="fa-solid fa-graduation-cap"></i> Formation : {{ $cours->formation->titre }}</p>
    <p><i class="fa-solid fa-user"></i> Formateur : {{ $cours->formateur->name ?? 'Non défini' }}</p>
    <p><i class="fa-solid fa-calendar"></i> Jour : {{ $cours->jour ?? 'N/A' }}</p>
    <p><i class="fa-solid fa-clock"></i> Horaire : {{ $cours->heure_debut ?? 'N/A' }} - {{ $cours->heure_fin ?? 'N/A' }}</p>

    <p class="text-muted">
        <i class="fa-solid fa-info-circle"></i> Contenu du cours (PDF, vidéo, liens…) à ajouter.
    </p>

    <a href="{{ route('coursFormation.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Retour
    </a>
</div>
@endsection
