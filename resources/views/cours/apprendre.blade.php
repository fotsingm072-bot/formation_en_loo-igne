@extends('layouts.app')

@section('title', 'Apprendre le Cours')

@section('content')
<div class="container mt-4">
    <h1>{{ $cours->matiere ?? 'Cours' }}</h1>
    <h4>Formation : {{ $cours->formation->titre }}</h4>
    <p>Formateur : {{ $cours->formateur->name ?? 'Inconnu' }}</p>
    <p>Jour : {{ $cours->jour }} | Horaire : {{ $cours->heure_debut }} - {{ $cours->heure_fin }}</p>

    <hr>

    <h2>Contenu du cours</h2>
    <p>📄 Ici tu peux ajouter : vidéos, fichiers PDF, exercices, liens…</p>
</div>
@endsection
