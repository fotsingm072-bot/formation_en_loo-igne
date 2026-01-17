@extends('layouts.app')

@section('title', 'Dashboard Apprenant')

@section('content')
<div class="apprenant-dashboard container mt-4">

    {{-- 🔹 En-tête --}}
    <div class="dashboard-header mb-4">
        <h1>
            <i class="bi bi-person-circle"></i>
            Bonjour, {{ Auth::user()->name }}
        </h1>
        <p>Bienvenue sur votre espace apprenant.</p>
    </div>

    {{-- 🔹 Messages flash --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    {{-- ================= FORMATIONS ================= --}}
    <div class="dashboard-section mb-4">
        <h2>
            <i class="bi bi-book"></i> Vos formations
        </h2>

        @if(isset($formations) && $formations->count())
            <div class="row">
                @foreach($formations as $formation)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm d-flex flex-column">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $formation->titre }}</h5>
                                <p class="card-text text-muted">{{ $formation->description ?? 'Description non disponible' }}</p>

                                <p class="card-text mt-auto">
                                    <strong>Prix :</strong> {{ number_format($formation->prix, 0, ',', ' ') }} FCFA
                                </p>

                                @php
                                    $paid = $formation->pivot->is_paid ?? false;
                                @endphp

                                @if($paid)
                                    {{-- L’apprenant a déjà payé --}}
                                    <a href="{{ route('cours.showByFormation', $formation->id) }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-eye"></i> Voir les cours
                                    </a>
                                @else
                                    {{-- L’apprenant n’a pas payé : choix de paiement --}}
                                    <form action="{{ route('payment.mobile', $formation->id) }}" method="POST" class="mb-2">
                                        @csrf
                                        <button class="btn btn-success w-100">
                                            <i class="bi bi-phone"></i> Payer avec MTN Mobile Money
                                        </button>
                                    </form>

                                    <form action="{{ route('payment.orange', $formation->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-warning w-100">
                                            <i class="bi bi-phone"></i> Payer avec Orange Money
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted">Aucune formation disponible pour le moment.</p>
        @endif
    </div>

    {{-- ================= HISTORIQUE DES PAIEMENTS ================= --}}
    <div class="dashboard-section mb-4">
        <h2>
            <i class="bi bi-cash-stack"></i> Historique des paiements
        </h2>

        @if(isset($paiements) && $paiements->count())
            <ul class="list-group">
                @foreach($paiements as $paiement)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $paiement->formation->titre ?? 'Formation inconnue' }}
                        <span class="badge bg-success">
                            Payé le {{ \Carbon\Carbon::parse($paiement->paid_at)->format('d/m/Y') }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted">Aucun paiement enregistré.</p>
        @endif
    </div>

    {{-- ================= NOTIFICATIONS ================= --}}
    @php
        $notifications = \App\Models\Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Marquer toutes comme lues
        \App\Models\Notification::where('user_id', auth()->id())
            ->where('is_read', 0)
            ->update(['is_read' => 1]);
    @endphp

    <div class="dashboard-section mb-4">
        <h2>
            <i class="bi bi-bell"></i> Notifications
        </h2>

        <ul class="list-group">
            @foreach($notifications as $notif)
                <li class="list-group-item {{ $notif->is_read ? '' : 'fw-bold' }}">
                    <i class="bi bi-info-circle"></i> {{ $notif->message }}
                </li>
            @endforeach
        </ul>
    </div>

</div>
@endsection
