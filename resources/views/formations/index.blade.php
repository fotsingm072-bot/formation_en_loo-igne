@extends('layouts.app')

@section('title', 'Nos formations')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4"><i class="fa-solid fa-graduation-cap"></i> Nos formations</h1>

    @if($formations->count() > 0)
        <div class="row">
            @foreach($formations as $formation)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">

                            {{-- Titre et description --}}
                            <h5 class="card-title">{{ $formation->titre }}</h5>
                            <p class="card-text">{{ $formation->description }}</p>

                            {{-- Infos pour les apprenants --}}
                            @if(Auth::user()->isApprenant())
                                <p>
                                    <strong>Prix :</strong> {{ number_format($formation->prix, 0, ',', ' ') }} FCFA <br>
                                    <strong>Cours disponibles :</strong> {{ $formation->cours->count() }}
                                </p>

                                {{-- Actions paiement ou accès cours --}}
                                @if(in_array($formation->id, $paidFormationIds))
                                    <a href="{{ route('cours.showByFormation', $formation->id) }}" class="btn btn-primary mt-auto w-100">
                                        <i class="fa-solid fa-book"></i> Voir les cours
                                    </a>
                                @else
                                    {{-- Boutons de paiement --}}
                                    <form action="{{ route('payment.mobile', $formation->id) }}" method="POST" class="mb-2 mt-auto">
                                        @csrf
                                        <button class="btn btn-success w-100">
                                            💚 Payer avec MTN Mobile Money
                                        </button>
                                    </form>

                                    <form action="{{ route('payment.orange', $formation->id) }}" method="POST" class="mt-1">
                                        @csrf
                                        <button class="btn btn-warning w-100">
                                            🟧 Payer avec Orange Money
                                        </button>
                                    </form>
                                @endif
                            @else
                                {{-- Formateur/Admin : accès aux cours sans paiement --}}
                                <a href="{{ route('cours.showByFormation', $formation->id) }}" class="btn btn-primary mt-auto w-100">
                                    <i class="fa-solid fa-book"></i> Voir les cours
                                </a>
                            @endif

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">
            <i class="fa-solid fa-exclamation-circle"></i> Aucune formation disponible pour le moment.
        </div>
    @endif

</div>
@section('styles')
<style>
/* --- Wrapper --- */
.container {
    max-width: 1200px;
    margin: auto;
    padding: 20px;
    font-family: 'Arial', sans-serif;
    background-color: #f1f7f5;
}

/* Titre principal */
h1 {
    font-size: 2rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #1e293b;
}

/* --- Cartes formations avec prix vertical --- */
.card-wrapper {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.card {
    display: flex;
    background: #d8eedf;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05), 0 4px 10px rgba(0,0,0,0.03);
    transition: all 0.4s ease;
}

.card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 16px 40px rgba(0,0,0,0.12), 0 8px 20px rgba(0,0,0,0.06);
}

/* Prix vertical à gauche */
.card .price-column {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-right: 20px;
    min-width: 90px;
}

.card .price-column .badge {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: #9fcbd8;
    padding: 10px 12px;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: 600;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin-bottom: 10px;
}

/* Contenu de la carte */
.card-body {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

/* Titre et description */
.card-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 0.6rem;
    color: #0f172a;
}

.card-text {
    font-size: 0.95rem;
    color: #334155;
    flex-grow: 1;
    margin-bottom: 1rem;
    line-height: 1.5;
}

/* Boutons */
.card .btn-group {
    display: flex;
    flex-direction: column;
    gap: 10px; /* espace entre boutons */
    margin-top: 15px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 0.95rem;
    padding: 12px 18px;
    border-radius: 12px;
    cursor: pointer;
    border: none;
    font-weight: 500;
    transition: all 0.3s ease;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.btn-primary {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: #ffffff;
}
.btn-success {
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
}
.btn-warning {
    background: linear-gradient(135deg, #f97316, #fb923c);
    color: #fff;
}

/* Alertes */
.alert {
    padding: 12px 16px;
    border-radius: 12px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
}

.alert-warning {
    background-color: #fef3c7;
    color: #b45309;
}

.alert-success {
    background-color: #d1fae5;
    color: #065f46;
}

/* Responsive */
@media (max-width: 992px) {
    .card {
        flex-direction: column;
    }
    .card .price-column {
        flex-direction: row;
        justify-content: flex-start;
        margin-bottom: 10px;
        min-width: auto;
    }
}

@media (max-width: 576px) {
    h1 { font-size: 1.6rem; }
    .card-title { font-size: 1.15rem; }
    .card-text { font-size: 0.9rem; }
    .btn { font-size: 0.9rem; padding: 10px; }
    .card .price-column .badge { font-size: 0.8rem; padding: 6px 10px; }
}
</style>
@endsection

@endsection
