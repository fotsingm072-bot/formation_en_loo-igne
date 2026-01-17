@extends('layouts.app')

@section('title', 'Détails du cours')

@section('content')
<div class="container mt-4">

    {{-- En-tête et retour dashboard --}}
    <div class="page-header">
        <a href="{{ route('formateur.dashboard') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Retour au dashboard
        </a>
        <h1>Détails du cours</h1>
    </div>

    {{-- Carte du cours --}}
    <div class="cours-detail-card mb-4">
        <div class="cours-header">
            <div>
                <h2>{{ $cours->titre }}</h2>
                <span class="badge badge-primary">{{ $cours->jour ?? 'Non défini' }}</span>
            </div>
            <div>
                <a href="{{ route('coursFormation.edit', $cours->id) }}" class="btn btn-warning">
                    <i class="fa-solid fa-pen"></i> Modifier
                </a>
            </div>
        </div>

        {{-- Infos du cours --}}
        <div class="cours-info-grid">
            <div class="info-item">
                <i class="fa-solid fa-graduation-cap"></i>
                <div>
                    <strong>Formation</strong>
                    <p>{{ $cours->formation->titre ?? 'N/A' }}</p>
                </div>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-clock"></i>
                <div>
                    <strong>Horaires</strong>
                    <p>{{ $cours->heure_debut ?? '--' }} - {{ $cours->heure_fin ?? '--' }}</p>
                </div>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-calendar"></i>
                <div>
                    <strong>Jour</strong>
                    <p>{{ $cours->jour ?? 'Non défini' }}</p>
                </div>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-chalkboard-user"></i>
                <div>
                    <strong>Formateur</strong>
                    <p>{{ $formateur->name }}</p>
                </div>
            </div>
        </div>

        {{-- Description --}}
        @if($cours->description)
        <div class="cours-description">
            <h3>Description</h3>
            <p>{{ $cours->description }}</p>
        </div>
        @endif
    </div>

    {{-- Section Ressources --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fa-solid fa-folder-open"></i> Ressources du cours</h4>
            <a href="{{ route('ressources.create', $cours->id) }}" class="btn btn-light">
                <i class="fa-solid fa-plus"></i> Ajouter une ressource
            </a>
        </div>
        <div class="card-body">
            @if($cours->ressources && $cours->ressources->count() > 0)
                <div class="row mb-4 text-center">
                    <div class="col-md-4 mb-2">
                        <div class="alert alert-info mb-0">
                            <i class="fa-solid fa-file-pdf fa-2x"></i>
                            <strong>{{ $cours->ressources->where('type', 'pdf')->count() }}</strong> PDFs
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="alert alert-primary mb-0">
                            <i class="fa-solid fa-video fa-2x"></i>
                            <strong>{{ $cours->ressources->where('type', 'video')->count() }}</strong> Vidéos
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="alert alert-secondary mb-0">
                            <i class="fa-solid fa-file fa-2x"></i>
                            <strong>{{ $cours->ressources->where('type', 'autre')->count() }}</strong> Autres fichiers
                        </div>
                    </div>
                </div>

                {{-- Liste des ressources --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Type</th>
                                <th>Titre</th>
                                <th>Description</th>
                                <th>Taille</th>
                                <th>Ordre</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cours->ressources->sortBy('ordre') as $ressource)
                            <tr>
                                <td class="text-center">
                                    @if($ressource->type == 'pdf')
                                        <i class="fa-solid fa-file-pdf text-danger fa-2x"></i>
                                    @elseif($ressource->type == 'video')
                                        <i class="fa-solid fa-video text-primary fa-2x"></i>
                                    @else
                                        <i class="fa-solid fa-file text-secondary fa-2x"></i>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $ressource->titre }}</strong><br>
                                    <small class="text-muted">{{ $ressource->nom_original }}</small>
                                </td>
                                <td>
                                    <small>{{ Str::limit($ressource->description ?? 'Aucune description', 50) }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $ressource->taille_formatee }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $ressource->ordre }}</span>
                                </td>
                                <td class="text-center">
                                    @if($ressource->est_gratuit)
                                        <span class="badge bg-success"><i class="fa-solid fa-check"></i> Gratuit</span>
                                    @else
                                        <span class="badge bg-warning"><i class="fa-solid fa-lock"></i> Payant</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('ressources.download', $ressource->id) }}" class="btn btn-info" title="Télécharger">
                                            <i class="fa-solid fa-download"></i>
                                        </a>
                                        <a href="{{ route('ressources.edit', $ressource->id) }}" class="btn btn-warning" title="Modifier">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('ressources.destroy', $ressource->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Supprimer">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <div class="text-center py-5">
                    <i class="fa-solid fa-folder-open fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune ressource ajoutée</h5>
                  
                </div>
            @endif
        </div>
    </div>

  {{-- Section Apprenants Inscrits --}}
@if($cours->formation && $cours->formation->apprenants->isNotEmpty())
<div class="cours-detail-card mb-4">
    <h4 class="mb-3"><i class="fa-solid fa-users"></i> Apprenants inscrits ({{ $cours->formation->apprenants->count() }})</h4>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Statut paiement</th>
                    <th>Progression</th>
                    <th>Date d'inscription</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cours->formation->apprenants as $apprenant)
                <tr>
                    <td>
                        <div class="apprenant-name">
                            <div class="apprenant-avatar-small">
                                {{ strtoupper(substr($apprenant->name, 0, 1)) }}
                            </div>
                            <strong>{{ $apprenant->name }}</strong>
                        </div>
                    </td>
                    <td>{{ $apprenant->email }}</td>
                    <td>
                        @if($apprenant->pivot->is_paid)
                            <span class="badge bg-success text-white">
                                <i class="fa-solid fa-check"></i> Payé
                            </span>
                        @else
                            <span class="badge bg-warning text-dark">
                                <i class="fa-solid fa-clock"></i> En attente
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="progress-wrapper">
                            <div class="progress-bar-small" style="width: {{ $apprenant->pivot->progress ?? 0 }}%">
                                {{ $apprenant->pivot->progress ?? 0 }}%
                            </div>
                        </div>
                    </td>
                    <td>{{ $apprenant->pivot->created_at ? $apprenant->pivot->created_at->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- CSS pour les apprenants --}}
<style>
.apprenant-name {
    display: flex;
    align-items: center;
    gap: 10px;
}

.apprenant-avatar-small {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #667eea; /* bleu */
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1rem;
}

.progress-wrapper {
    width: 100%;
    background: #e9ecef;
    border-radius: 10px;
    height: 20px;
    overflow: hidden;
}

.progress-bar-small {
    background: linear-gradient(90deg, #667eea, #764ba2);
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.75rem;
    transition: width 0.3s ease;
}

.badge {
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 0.85rem;
}

.badge.bg-success {
    background-color: #28a745 !important; /* vert vif pour payé */
    color: #fff;
}

.badge.bg-warning {
    background-color: #ffc107 !important; /* jaune pour en attente */
    color: #000;
}
</style>


</div>

{{-- CSS personnalisé appliqué à toutes les sections --}}
<style>
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.cours-detail-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
.cours-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #e9ecef; }
.cours-info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
.info-item { display: flex; align-items: flex-start; gap: 15px; padding: 15px; background: #f8f9fa; border-radius: 8px; }
.info-item i { font-size: 1.5rem; color: #667eea; }
.cours-description { margin-top: 20px; padding: 20px; background: #f8f9fa; border-radius: 8px; }
.progress-wrapper { width: 100%; background: #e9ecef; border-radius: 10px; height: 20px; overflow: hidden; }
.progress-bar-small { background: linear-gradient(90deg, #667eea, #764ba2); height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.75rem; transition: width 0.3s ease; }
.badge { padding: 5px 10px; border-radius: 5px; font-size: 0.85rem; }
.badge-primary { background: #667eea; color: white; }
.badge-success { background: #28a745; color: white; }
.badge-warning { background: #ffc107; color: #000; }
.badge-info { background: #17a2b8; color: white; }

/* ===== Carte principale Ressources ===== */
.card.shadow-sm {
    border-radius: 18px;
    border: none;
    box-shadow: 0 10px 28px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: all 0.3s ease;
}

.card.shadow-sm:hover {
    box-shadow: 0 18px 40px rgba(0,0,0,0.15);
}

/* ===== Header Ressources ===== */
.card-header.bg-success {
    background: linear-gradient(135deg, #28a745, #1e7e34);
    padding: 18px 22px;
    border-radius: 18px 18px 0 0;
}

.card-header h4 {
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* ===== Bouton Ajouter Ressource ===== */
.card-header .btn {
    border-radius: 12px;
    font-weight: 600;
    padding: 8px 16px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.card-header .btn-light {
    background: #ffffff;
    color: #1e7e34;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.card-header .btn-light:hover {
    background: #f0fff4;
    transform: translateY(-2px) scale(1.05);
}

/* ===== Corps ===== */
.card-body {
    background: #f9fbfd;
    padding: 25px;
}

/* ===== Cartes statistiques ===== */
.card-body .alert {
    border-radius: 16px;
    border: none;
    padding: 22px 15px;
    text-align: center;
    font-weight: 600;
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    transition: all 0.35s ease;
    cursor: default;
}

/* Hover effet lift */
.card-body .alert:hover {
    transform: translateY(-6px) scale(1.03);
    box-shadow: 0 14px 35px rgba(0,0,0,0.15);
}

/* ===== Styles par type ===== */
.alert-info {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    color: #0c5460;
}

.alert-primary {
    background: linear-gradient(135deg, #d6e4ff, #b6ccfe);
    color: #0b2e59;
}

.alert-secondary {
    background: linear-gradient(135deg, #e2e3e5, #d6d8db);
    color: #383d41;
}

/* ===== Icônes ===== */
.alert i {
    display: block;
    margin-bottom: 8px;
    color: rgba(0,0,0,0.65);
    transition: transform 0.4s ease, color 0.4s ease;
}

/* Animation icône */
.alert:hover i {
    transform: scale(1.25) rotate(8deg);
    color: #000;
}

/* ===== Compteurs ===== */
.alert strong {
    font-size: 1.8rem;
    display: block;
    margin-top: 5px;
}

/* ===== Responsive ===== */
@media (max-width: 767px) {
    .card-header {
        flex-direction: column;
        gap: 12px;
        text-align: center;
    }

    .card-header .btn {
        width: 100%;
        justify-content: center;
    }
}
a,
a:hover,
a:focus,
a:active {
    text-decoration: none !important;
}

/* Bouton "Ajouter une ressource" */
.card-header .btn,
.card-header .btn:hover {
    text-decoration: none !important;
    }
.fa-solid {
    text-decoration: none !important;
}

/* Empêcher les soulignements Bootstrap */
.btn,
.btn:hover,
.btn:focus {
    text-decoration: none !important;
}

/* ===== Bouton Modifier ===== */
.btn-warning {
    background: linear-gradient(135deg, #ffc107, #ff9800);
    border: none;
    color: #212529;
    font-weight: 700;
    border-radius: 12px;
    padding: 10px 18px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 6px 18px rgba(255, 193, 7, 0.35);
    transition: all 0.3s ease;
    text-decoration: none !important;
}

/* Hover */
.btn-warning:hover {
    background: linear-gradient(135deg, #ffb300, #fb8c00);
    color: #212529;
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 10px 26px rgba(255, 152, 0, 0.45);
}

/* Focus / Active */
.btn-warning:focus,
.btn-warning:active {
    outline: none;
    box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.35);
}

/* Icône */
.btn-warning i {
    font-size: 1rem;
    transition: transform 0.3s ease;
}

/* Animation icône */
.btn-warning:hover i {
    transform: rotate(-12deg) scale(1.15);
}

/* Suppression soulignement lien */
.btn-warning,
.btn-warning:hover {
    text-decoration: none !important;
}

</style>



@endsection
