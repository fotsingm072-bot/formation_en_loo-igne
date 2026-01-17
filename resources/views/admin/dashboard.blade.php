@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="admin-page">
    <div class="admin-container">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success admin-alert">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger admin-alert">
                <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Titre --}}
        <h1 class="admin-title">
            <i class="fa-solid fa-user-shield"></i>
            Bonjour, {{ Auth::user()->name }} (Admin)
        </h1>

        {{-- ================= FORMATEURS ================= --}}
        <h2 class="admin-section-title">
            <i class="fa-solid fa-chalkboard-user"></i> Gestion des Formateurs
        </h2>

        @foreach($formateurs as $formateur)
        <div class="admin-card admin-formateur-card">

            <div class="admin-user-info">
           <img src="{{ $formateur->photo ? asset('images/'.$formateur->photo) : asset('images/default-avatar.png') }}" 
     alt="{{ $formateur->nom }}" class="about-team-photo mb-2">
                <div>
                    <h5>{{ $formateur->name }}</h5>
                    <small>{{ $formateur->email }}</small>
                </div>
            </div>

            {{-- Assigner formation --}}
            <form method="POST" action="{{ route('admin.formateur.assign', $formateur->id) }}" class="admin-form">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Spécialité</label>
                        <input type="text" name="specialite" class="form-control" value="{{ $formateur->specialite }}">
                    </div>
                    <div class="col-md-6">
                        <label>Formation</label>
                        <select name="formation_id" class="form-select">
                            <option value="">-- Choisir une formation --</option>
                            @foreach($formations as $formation)
                                <option value="{{ $formation->id }}" @selected($formateur->formation_id == $formation->id)>
                                    {{ $formation->titre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary admin-btn mt-2 confirm-action">
                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                </button>
            </form>

            {{-- Ajouter cours --}}
            <h5 class="admin-subtitle mt-3">
                <i class="fa-solid fa-plus"></i> Ajouter un cours
            </h5>

            <form method="POST" action="{{ route('admin.cours.store') }}" class="row g-2 admin-form">
                @csrf
                <input type="hidden" name="formateur_id" value="{{ $formateur->id }}">

                <div class="col-md-4">
                    <label>Titre</label>
                    <input type="text" name="titre" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label>Jour</label>
                    <input type="text" name="jour" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label>Début</label>
                    <input type="time" name="heure_debut" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label>Fin</label>
                    <input type="time" name="heure_fin" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>Formation</label>
                    <select name="formation_id" class="form-select" required>
                        <option value="">-- Choisir une formation --</option>
                        @foreach($formations as $formation)
                            <option value="{{ $formation->id }}" @selected($formateur->formation_id == $formation->id)>
                                {{ $formation->titre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <button class="btn btn-success admin-btn mt-2 confirm-action">
                        <i class="fa-solid fa-book"></i> Ajouter le cours
                    </button>
                </div>
            </form>

            {{-- Liste des cours --}}
            @if($formateur->cours->count())
            <h6 class="admin-subtitle mt-3">
                <i class="fa-solid fa-book-open"></i> Cours attribués
            </h6>

            <ul class="list-group admin-list">
                @foreach($formateur->cours as $cours)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $cours->titre }} ({{ $cours->jour }} {{ $cours->heure_debut }} - {{ $cours->heure_fin }})</span>
                    <div class="admin-actions">
                        <a href="{{ route('admin.cours.edit', $cours->id) }}" class="btn btn-warning btn-sm admin-btn">
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        <form method="POST" action="{{ route('admin.cours.destroy', $cours->id) }}" class="d-inline confirm-form">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm admin-btn">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.cours.notify-start', $cours->id) }}" class="d-inline confirm-form">
                            @csrf
                            <button class="btn btn-success btn-sm admin-btn">
                                <i class="fa-solid fa-play"></i>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.cours.notify-end', $cours->id) }}" class="d-inline confirm-form">
                            @csrf
                            <button class="btn btn-primary btn-sm admin-btn">
                                <i class="fa-solid fa-flag-checkered"></i>
                            </button>
                        </form>
                    </div>
                </li>
                @endforeach
            </ul>
            @endif

            {{-- Supprimer formateur --}}
            <form method="POST" action="{{ route('admin.formateur.delete', $formateur->id) }}" class="mt-3 confirm-form">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm admin-btn">
                    <i class="fa-solid fa-trash"></i> Supprimer formateur
                </button>
            </form>

        </div>
        @endforeach
{{-- ================= APPRENANTS ================= --}}
<h2 class="admin-section-title mt-5">
    <i class="fa-solid fa-users"></i> Gestion des Apprenants
</h2>

@foreach($apprenants as $apprenant)
<div class="admin-card admin-apprenant-card">

    <div class="admin-user-info">
        <img src="{{ $apprenant->photo ? asset('apprenant/'.$apprenant->photo) : asset('default-user.png') }}"
             class="admin-avatar">
        <div>
            <h5>{{ $apprenant->name }}</h5>
            <small>{{ $apprenant->email }}</small>
        </div>
    </div>

    {{-- Formations et statut de paiement --}}
    <div class="apprenant-formations mt-2">
        <h6>Formations inscrites :</h6>
        @if($apprenant->formations->count())
            <ul class="list-group">
                @foreach($apprenant->formations as $formation)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $formation->titre }}
                        @if($formation->pivot->is_paid)
                            <span class="badge bg-success">Payé</span>
                        @else
                            <span class="badge bg-danger">Non payé</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted">Aucune formation</p>
        @endif
    </div>

    {{-- Modifier apprenant --}}
    <form method="POST" action="{{ route('admin.apprenant.update', $apprenant->id) }}" class="admin-form mt-2">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <label>Nom</label>
                <input type="text" name="name" class="form-control" value="{{ $apprenant->name }}" required>
            </div>
            <div class="col-md-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $apprenant->email }}" required>
            </div>
        </div>
        <button class="btn btn-primary admin-btn mt-2 confirm-action">
            <i class="fa-solid fa-floppy-disk"></i> Enregistrer
        </button>
    </form>

    {{-- Supprimer apprenant --}}
    <form method="POST" action="{{ route('admin.apprenant.delete', $apprenant->id) }}" class="mt-2 confirm-form">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm admin-btn">
            <i class="fa-solid fa-trash"></i> Supprimer apprenant
        </button>
    </form>

</div>
@endforeach


    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Confirmation avant chaque action sensible
document.querySelectorAll('.confirm-form, .confirm-action').forEach(form => {
    form.addEventListener('submit', function(e) {
        if (!confirm('Confirmer cette action ?')) {
            e.preventDefault();
        }
    });
});
</script>
@endsection
