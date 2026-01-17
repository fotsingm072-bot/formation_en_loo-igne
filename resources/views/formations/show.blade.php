@extends('layouts.app')

@section('title', $formation->titre)

@section('content')
<div class="container mt-4">

    {{-- Titre Formation --}}
    <h1 class="mb-3">
        <i class="fa-solid fa-graduation-cap"></i> {{ $formation->titre }}
    </h1>

    {{-- Description --}}
    <p>{{ $formation->description }}</p>

    {{-- Infos Formation --}}
    <p>
        <i class="fa-regular fa-calendar"></i>
        {{ $formation->date_debut ?? 'N/A' }} → {{ $formation->date_fin ?? 'N/A' }} <br>

        <i class="fa-regular fa-clock"></i>
        {{ $formation->heure_debut ?? 'N/A' }} - {{ $formation->heure_fin ?? 'N/A' }} <br>

        {{-- Le prix n'est visible QUE pour l'apprenant --}}
        @if(auth()->user()->isApprenant())
            <i class="fa-solid fa-coins"></i>
            {{ number_format($formation->prix ?? 0, 0, ',', ' ') }} FCFA
        @endif
    </p>

    <hr>

    {{-- Accès aux cours --}}
    @if($aPaye)

        <h3 class="mb-3">
            <i class="fa-solid fa-book"></i> Cours de cette formation
        </h3>

        @if($cours->count())
            <ul class="list-group mb-4">
                @foreach($cours as $c)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fa-solid fa-book-open"></i>
                            {{ $c->titre ?? $c->matiere ?? 'Cours sans titre' }}
                        </span>
                        <a href="{{ route('cours.show', $c->id) }}" class="btn btn-sm btn-primary">
                            Voir le cours
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted">Aucun cours disponible pour cette formation.</p>
        @endif

        {{-- Liste des apprenants : visible uniquement pour admin et formateur --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isFormateur())
            <hr>
            <h4>Apprenants inscrits</h4>

            @forelse($apprenants as $apprenant)
                <p>{{ $apprenant->name }}</p>
            @empty
                <p class="text-muted">Aucun apprenant inscrit.</p>
            @endforelse
        @endif

    @else
        {{-- Apprenant non payé --}}
        <div class="alert alert-warning">
            Vous devez payer cette formation pour accéder aux cours.
        </div>

        <a href="{{ route('payment.page', $formation->id) }}" class="btn btn-success">
            Payer la formation
        </a>
    @endif

</div>
<style>
    /* =========================
   CONTAINER FORMATION
========================= */

.container {
    max-width: 1100px;
}

/* ===== TITRE ===== */
.container h1 {
    font-size: 2rem;
    font-weight: 800;
    color: #212529;
    display: flex;
    align-items: center;
    gap: 10px;
}

.container h1 i {
    color: #0d6efd;
}

/* ===== DESCRIPTION ===== */
.container > p {
    font-size: 0.95rem;
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 15px;
}

/* ===== INFOS FORMATION ===== */
.container p i {
    color: #0d6efd;
    margin-right: 6px;
}

/* Séparation */
.container hr {
    border: none;
    height: 1px;
    background: linear-gradient(to right, transparent, #dee2e6, transparent);
    margin: 30px 0;
}

/* =========================
   LISTE DES COURS
========================= */

.list-group {
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 10px 26px rgba(0,0,0,0.08);
}

.list-group-item {
    border: none;
    padding: 14px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: background 0.25s ease;
}

.list-group-item:not(:last-child) {
    border-bottom: 1px solid #f1f1f1;
}

.list-group-item:hover {
    background: #f8f9fa;
}

.list-group-item span {
    font-weight: 600;
    color: #212529;
    display: flex;
    align-items: center;
    gap: 8px;
}

.list-group-item span i {
    color: #198754;
}

/* =========================
   BOUTON VOIR COURS
========================= */

.list-group-item .btn-primary {
    border-radius: 10px;
    font-weight: 700;
    padding: 6px 14px;
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    border: none;
    box-shadow: 0 6px 18px rgba(13,110,253,0.35);
    transition: all 0.3s ease;
}

.list-group-item .btn-primary:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 10px 26px rgba(13,110,253,0.45);
}

/* =========================
   APPRENANTS
========================= */

.container h4 {
    font-weight: 800;
    margin-bottom: 15px;
}

.container h4 + p {
    background: #f8f9fa;
    padding: 10px 14px;
    border-radius: 10px;
    margin-bottom: 8px;
    font-weight: 600;
    color: #212529;
}

/* =========================
   ALERTES
========================= */

.alert-warning {
    border-radius: 14px;
    font-weight: 700;
    background: linear-gradient(135deg, #ffc107, #ff9800);
    color: #212529;
    box-shadow: 0 10px 26px rgba(255,193,7,0.45);
}

/* =========================
   BOUTON PAIEMENT
========================= */

.btn-success {
    border-radius: 12px;
    font-weight: 800;
    padding: 10px 20px;
    background: linear-gradient(135deg, #28a745, #1e7e34);
    border: none;
    box-shadow: 0 8px 22px rgba(40,167,69,0.4);
    transition: all 0.3s ease;
}

.btn-success:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 12px 30px rgba(40,167,69,0.55);
}

/* =========================
   LIENS
========================= */

a,
a:hover {
    text-decoration: none !important;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 768px) {
    .container h1 {
        font-size: 1.6rem;
    }

    .list-group-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .list-group-item .btn {
        align-self: flex-end;
    }
}

    </style>
@endsection
