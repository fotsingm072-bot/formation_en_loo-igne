@extends('layouts.app')

@section('title', 'Gestion des Cours Admin')

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
@endsection

@section('content')
<div class="container mt-4">

    <h1><i class="fa-solid fa-book"></i> Tous les Cours</h1>
    <hr>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}</div>
    @endif

    {{-- Liste des cours --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Formation</th>
                <th>Formateur</th>
                <th>Jour / Horaire</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cours as $c)
            <tr>
                <td>{{ $c->titre }}</td>
                <td>{{ $c->formation->titre ?? 'Non assignée' }}</td>
                <td>{{ $c->formateur->name ?? 'Non assigné' }}</td>
                <td>{{ $c->jour ?? '' }} {{ $c->heure_debut ?? '' }} - {{ $c->heure_fin ?? '' }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route('admin.cours.edit', $c->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i></a>
                    <form method="POST" action="{{ route('admin.cours.destroy', $c->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                    </form>
                    <form method="POST" action="{{ route('admin.cours.notify-start', $c->id) }}">
                        @csrf
                        <button class="btn btn-success btn-sm"><i class="fa-solid fa-play"></i></button>
                    </form>
                    <form method="POST" action="{{ route('admin.cours.notify-end', $c->id) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm"><i class="fa-solid fa-flag-checkered"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
