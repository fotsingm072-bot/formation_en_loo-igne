@extends('layouts.app')

@section('title', 'Gestion des Formations Admin')

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
@endsection

@section('content')
<div class="container mt-4">

    <h1><i class="fa-solid fa-graduation-cap"></i> Toutes les Formations</h1>
    <hr>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}</div>
    @endif

    {{-- Liste des formations --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Formateurs associés</th>
                <th>Nombre de cours</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($formations as $f)
            <tr>
                <td>{{ $f->titre }}</td>
                <td>
                    @foreach($f->cours as $c)
                        <span class="badge bg-info">{{ $c->formateur->name ?? 'Non assigné' }}</span>
                    @endforeach
                </td>
                <td>{{ $f->cours->count() }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route('admin.formations.edit', $f->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i></a>
                    <form method="POST" action="{{ route('admin.formations.destroy', $f->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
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
