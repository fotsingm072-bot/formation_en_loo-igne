@extends('layouts.app')

@section('title', 'Dashboard Formateur')

@section('content')
<div class="formateur-page">

    {{-- Messages --}}
    @if(session('success'))
        <div class="formateur-alert success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="formateur-alert error">{{ session('error') }}</div>
    @endif

    {{-- En-tête amélioré avec photo et statistiques --}}
    <div class="formateur-header">
        <div class="formateur-profile">
            <img src="{{ $formateur->photo ? asset('images/'.$formateur->photo) : asset('images/default-avatar.png') }}" 
                 alt="{{ $formateur->name }}" 
                 class="formateur-avatar">
            <div class="formateur-info">
                <h1>Bienvenue {{ $formateur->name }}</h1>
                <p>
                    Rôle : <strong>{{ $formateur->role }}</strong> |
                    Spécialité : <strong>{{ $formateur->specialite ?? 'Non définie' }}</strong>
                </p>
            </div>
        </div>

        {{-- Statistiques rapides --}}
        <div class="formateur-stats">
            <div class="stat-box">
                <i class="fa-solid fa-book"></i>
                <div>
                    <h3>{{ $stats['total_cours'] ?? $cours->count() }}</h3>
                    <p>Cours attribués</p>
                </div>
            </div>
            <div class="stat-box">
                <i class="fa-solid fa-users"></i>
                <div>
                    <h3>{{ $stats['apprenants_inscrits'] ?? 0 }}</h3>
                    <p>Apprenants</p>
                </div>
            </div>
            <div class="stat-box">
                <i class="fa-solid fa-graduation-cap"></i>
                <div>
                    <h3>{{ $formation ? 1 : 0 }}</h3>
                    <p>Formation(s)</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Ma Formation Principale --}}
    @if($formation)
    <section class="formateur-section formation-principale">
        <h2><i class="fa-solid fa-graduation-cap"></i> Ma Formation Principale</h2>
        
        <div class="formation-card-detail">
            <div class="formation-visual">
             <img src="{{ $formateur->photo ? asset('images/'.$formateur->photo) : asset('images/default-avatar.png') }}" 
     alt="{{ $formateur->name }}" 
     class="formateur-avatar">
                    
            </div>
            
            <div class="formation-content">
                <h3>{{ $formation->titre }}</h3>
                <p class="formation-description">{{ $formation->description }}</p>
                
                <div class="formation-meta">
                    <span class="meta-item">
                        <i class="fa-solid fa-clock"></i> {{ $formation->duree }}
                    </span>
                    <span class="meta-item">
                        <i class="fa-solid fa-signal"></i> {{ $formation->niveau }}
                    </span>
                    <span class="meta-item">
                        <i class="fa-solid fa-tag"></i> {{ number_format($formation->prix, 0, ',', ' ') }} FCFA
                    </span>
                    <span class="meta-item">
                        <i class="fa-solid fa-users"></i> {{ $formation->apprenants->count() }} inscrits
                    </span>
                </div>

                <div class="formation-details-grid">
                    <div class="detail-item">
                        <strong>Objectifs :</strong>
                        <p>{{ $formation->objectifs }}</p>
                    </div>
                    <div class="detail-item">
                        <strong>Prérequis :</strong>
                        <p>{{ $formation->prerequis }}</p>
                    </div>
                    <div class="detail-item">
                        <strong>Période :</strong>
                     <p>
        Du {{ \Carbon\Carbon::parse($formation->date_debut)->format('d/m/Y') }} 
        au {{ \Carbon\Carbon::parse($formation->date_fin)->format('d/m/Y') }}
    </p>
                    </div>
                    <div class="detail-item">
                        <strong>Horaires :</strong>
                        <p>{{ $formation->heure_debut }} - {{ $formation->heure_fin }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @else
    <section class="formateur-section">
        <div class="formateur-alert warning">
            <i class="fa-solid fa-exclamation-triangle"></i> 
            Aucune formation ne vous a encore été assignée. Contactez l'administrateur.
        </div>
    </section>
    @endif

    {{-- Section cours --}}
    <section class="formateur-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-book"></i> Mes cours à enseigner</h2>
            <div class="section-actions">
                <a href="{{ route('coursFormation.create') }}" class="btn btn-success">
                    <i class="fa-solid fa-plus"></i> Ajouter un cours
                </a>
                <a href="{{ route('coursFormation.index') }}" class="btn btn-primary">
                    <i class="fa-solid fa-list"></i> Gérer les cours
                </a>
            </div>
        </div>

        @if(($cours ?? collect())->count())
            <div class="formateur-table-wrapper">
                <table class="formateur-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Formation</th>
                            <th>Jour</th>
                            <th>Horaire</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cours as $coursItem)
                            <tr>
                                <td><strong>{{ $coursItem->titre }}</strong></td>
                                <td>
                                    <span class="badge badge-info">
                                        {{ $coursItem->formation->titre ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ $coursItem->jour ?? '--' }}</td>
                                <td>
                                    <i class="fa-solid fa-clock"></i>
                                    {{ $coursItem->heure_debut ?? '--' }} - {{ $coursItem->heure_fin ?? '--' }}
                                </td>
                                <td>
                                    <a href="{{ route('formateur.cours.details', $coursItem->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-eye"></i> Détails
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="formateur-empty">
                <i class="fa-solid fa-info-circle"></i> 
                Aucun cours attribué pour le moment.
            </p>
        @endif
    </section>

    {{-- Section emploi du temps --}}
    <section class="formateur-section">
        <h2><i class="fa-solid fa-calendar-days"></i> Mon emploi du temps</h2>

        @if(($emplois ?? collect())->count())
            <div class="formateur-planning">
                @foreach($emplois as $emploi)
                    <div class="planning-card">
                        <div class="planning-header">
                            <strong><i class="fa-solid fa-calendar"></i> {{ $emploi->jour }}</strong>
                            <span class="planning-time">
                                <i class="fa-solid fa-clock"></i>
                                {{ $emploi->heure_debut ?? '--' }} - {{ $emploi->heure_fin ?? '--' }}
                            </span>
                        </div>

                        <div class="planning-body">
                            @if($emploi->cours)
                                <div class="planning-cours">
                                    <h4>{{ $emploi->cours->titre }}</h4>
                                    <p>
                                        <i class="fa-solid fa-graduation-cap"></i>
                                        Formation : {{ $emploi->cours->formation->titre ?? 'N/A' }}
                                    </p>
                                    @if($emploi->salle)
                                        <p>
                                            <i class="fa-solid fa-door-open"></i>
                                            Salle : {{ $emploi->salle }}
                                        </p>
                                    @endif
                                </div>
                            @else
                                <em class="text-muted">Aucun cours prévu</em>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="formateur-empty">
                <i class="fa-solid fa-info-circle"></i> 
                Aucun créneau défini dans votre emploi du temps.
            </p>
        @endif
    </section>

    {{-- Mes Apprenants --}}
    @if($formation && $formation->apprenants->isNotEmpty())
    <section class="formateur-section">
        <h2><i class="fa-solid fa-users"></i> Mes Apprenants ({{ $formation->apprenants->count() }})</h2>
        
        <div class="apprenants-grid">
            @foreach($formation->apprenants as $apprenant)
                <div class="apprenant-card">
                    <div class="apprenant-header">
                        <div class="apprenant-avatar">
                            {{ substr($apprenant->name, 0, 1) }}
                        </div>
                        <div>
                            <h4>{{ $apprenant->name }}</h4>
                            <small>{{ $apprenant->email }}</small>
                        </div>
                    </div>
                    
                    <div class="apprenant-info">
                        <div class="info-row">
                            <span>Statut paiement :</span>
                            @if($apprenant->pivot->is_paid)
                                <span class="badge badge-success">
                                    <i class="fa-solid fa-check"></i> Payé
                                </span>
                            @else
                                <span class="badge badge-warning">
                                    <i class="fa-solid fa-clock"></i> En attente
                                </span>
                            @endif
                        </div>
                        
                        <div class="info-row">
                            <span>Progression :</span>
                            <div class="progress-container">
                                <div class="progress-bar" style="width: {{ $apprenant->pivot->progress ?? 0 }}%">
                                    {{ $apprenant->pivot->progress ?? 0 }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Notifications --}}
    @php
        $notifications = \App\Models\Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        \App\Models\Notification::where('user_id', auth()->id())
            ->where('is_read', 0)
            ->update(['is_read' => 1]);
    @endphp

    <section class="formateur-section">
        <h2><i class="fa-solid fa-bell"></i> Notifications récentes</h2>

        <ul class="formateur-notifications">
            @forelse($notifications as $notif)
                <li class="notification-item {{ $notif->is_read ? '' : 'unread' }}">
                    <div class="notif-icon">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div class="notif-content">
                        <p>{{ $notif->message }}</p>
                        <small class="notif-time">
                            <i class="fa-solid fa-clock"></i>
                            {{ $notif->created_at->diffForHumans() }}
                        </small>
                    </div>
                </li>
            @empty
                <li class="formateur-empty">
                    <i class="fa-solid fa-info-circle"></i>
                    Aucune notification
                </li>
            @endforelse
        </ul>
    </section>

</div>
<style>
/* ===== Style commun à tous les boutons dashboard ===== */
.btn-success,
.btn-primary {
    border: none;
    font-weight: 700;
    border-radius: 12px;
    padding: 10px 18px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    text-decoration: none !important;
}

/* ===== Bouton Ajouter un cours (VERT) ===== */
.btn-success {
    background: linear-gradient(135deg, #28a745, #1e7e34);
    color: #ffffff;
}

.btn-success:hover {
    background: linear-gradient(135deg, #218838, #1b5e20);
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 10px 26px rgba(40, 167, 69, 0.45);
    color: #ffffff;
}

/* ===== Bouton Gérer les cours (BLEU) ===== */
.btn-primary {
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    color: #ffffff;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0b5ed7, #084298);
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 10px 26px rgba(13, 110, 253, 0.45);
    color: #ffffff;
}

/* ===== Focus / Active ===== */
.btn-success:focus,
.btn-primary:focus,
.btn-success:active,
.btn-primary:active {
    outline: none;
    box-shadow: 0 0 0 4px rgba(0,0,0,0.15);
}

/* ===== Icônes ===== */
.btn-success i,
.btn-primary i {
    font-size: 1rem;
    transition: transform 0.3s ease;
}

/* Animation icône */
.btn-success:hover i {
    transform: rotate(15deg) scale(1.2);
}

.btn-primary:hover i {
    transform: scale(1.2);
}

/* ===== Suppression soulignement ===== */
.btn-success,
.btn-primary,
.btn-success:hover,
.btn-primary:hover {
    text-decoration: none !important;
}
/* =========================
   PAGE FORMATEUR
========================= */

.formateur-page {
    background: #f4f6f9;
    padding: 30px;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
}

/* ===== ALERTES ===== */
.formateur-alert {
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-weight: 600;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

.formateur-alert.success {
    background: linear-gradient(135deg, #28a745, #1e7e34);
    color: #fff;
}

.formateur-alert.error {
    background: linear-gradient(135deg, #dc3545, #a71d2a);
    color: #fff;
}

/* =========================
   HEADER FORMATEUR
========================= */

.formateur-header {
    background: #ffffff;
    border-radius: 18px;
    padding: 25px 30px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

/* ===== Profil ===== */
.formateur-profile {
    display: flex;
    align-items: center;
    gap: 22px;
    margin-bottom: 30px;
}

.formateur-avatar {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #0d6efd;
    box-shadow: 0 8px 20px rgba(13,110,253,0.35);
}

.formateur-info h1 {
    margin: 0;
    font-size: 1.6rem;
    font-weight: 800;
    color: #212529;
}

.formateur-info p {
    margin: 6px 0 0;
    color: #6c757d;
    font-size: 0.95rem;
}

/* =========================
   STATISTIQUES
========================= */

.formateur-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.stat-box {
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    color: #fff;
    border-radius: 16px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 18px;
    box-shadow: 0 10px 26px rgba(13,110,253,0.35);
    transition: all 0.3s ease;
}

.stat-box:nth-child(2) {
    background: linear-gradient(135deg, #28a745, #1e7e34);
    box-shadow: 0 10px 26px rgba(40,167,69,0.35);
}

.stat-box:nth-child(3) {
    background: linear-gradient(135deg, #ffc107, #ff9800);
    color: #212529;
    box-shadow: 0 10px 26px rgba(255,193,7,0.45);
}

/* Hover animation */
.stat-box:hover {
    transform: translateY(-6px) scale(1.03);
}

/* Icônes stats */
.stat-box i {
    font-size: 2.2rem;
    opacity: 0.9;
}

/* Texte stats */
.stat-box h3 {
    margin: 0;
    font-size: 1.6rem;
    font-weight: 800;
}

.stat-box p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 768px) {
    .formateur-profile {
        flex-direction: column;
        text-align: center;
    }

    .formateur-avatar {
        margin-bottom: 10px;
    }
}

/* ===== SUPPRESSION SOULIGNEMENT ===== */
a,
a:hover {
    text-decoration: none !important;
}
/* =========================
   SECTION FORMATION
========================= */

.formateur-section {
    margin-bottom: 40px;
}

.formateur-section h2 {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #212529;
}

.formateur-section h2 i {
    color: #0d6efd;
}

/* ===== CARTE FORMATION ===== */

.formation-principale {
    background: #ffffff;
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 14px 36px rgba(0,0,0,0.08);
}

/* Contenu principal */
.formation-card-detail {
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 30px;
    align-items: flex-start;
}

/* ===== VISUEL ===== */
.formation-visual {
    display: flex;
    justify-content: center;
}

.formation-visual .formateur-avatar {
    width: 160px;
    height: 160px;
    border-radius: 18px;
    object-fit: cover;
    border: 4px solid #0d6efd;
    box-shadow: 0 10px 26px rgba(13,110,253,0.35);
}

/* ===== CONTENU ===== */

.formation-content h3 {
    font-size: 1.6rem;
    font-weight: 800;
    margin-bottom: 10px;
    color: #212529;
}

.formation-description {
    color: #6c757d;
    font-size: 0.95rem;
    margin-bottom: 18px;
    line-height: 1.6;
}

/* ===== META INFOS ===== */

.formation-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 18px;
    margin-bottom: 25px;
}

.meta-item {
    background: #f1f5ff;
    color: #0d6efd;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.meta-item i {
    font-size: 0.9rem;
}

/* ===== DETAILS GRID ===== */

.formation-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 18px;
}

.detail-item {
    background: #f8f9fa;
    border-radius: 14px;
    padding: 16px 18px;
    box-shadow: inset 0 0 0 1px rgba(0,0,0,0.04);
}

.detail-item strong {
    display: block;
    font-size: 0.9rem;
    margin-bottom: 6px;
    color: #212529;
}

.detail-item p {
    margin: 0;
    font-size: 0.88rem;
    color: #6c757d;
    line-height: 1.5;
}

/* =========================
   ALERT WARNING
========================= */

.formateur-alert.warning {
    background: linear-gradient(135deg, #ffc107, #ff9800);
    color: #212529;
    padding: 16px 18px;
    border-radius: 14px;
    font-weight: 700;
    box-shadow: 0 8px 22px rgba(255,193,7,0.45);
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 768px) {
    .formation-card-detail {
        grid-template-columns: 1fr;
        text-align: center;
    }

    .formation-meta {
        justify-content: center;
    }

    .formation-details-grid {
        text-align: left;
    }
}

/* ===== SUPPRESSION SOULIGNEMENT ===== */
a,
a:hover {
    text-decoration: none !important;
}

</style>

@endsection