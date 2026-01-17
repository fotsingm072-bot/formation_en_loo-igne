@extends('layouts.app')

@section('title', 'Paiement de la formation')

{{-- Appel du CSS spécifique à cette page --}}
@section('styles')
<link rel="stylesheet" href="{{ asset('css/paiement.css') }}">
@endsection

@section('content')
<div class="payment-wrapper">

    <!-- Bouton retour -->
    <a href="{{ route('formations.index') }}" class="btn btn-secondary mb-3">
        <i class="fa-solid fa-arrow-left"></i> Retour aux formations
    </a>

    <!-- Titre et description de la formation -->
    <h1>{{ $formation->titre }}</h1>
    <p>{{ $formation->description }}</p>

    {{-- Paiement réservé aux apprenants --}}
    @if(auth()->user()->role === 'apprenant')
        <h2><i class="fa-solid fa-credit-card"></i> Paiement de la formation</h2>

        <div class="card p-4 shadow-sm">
            <p><strong>Prix :</strong> {{ number_format($formation->prix, 0, ',', ' ') }} FCFA</p>

            @if($aPaye)
                <div class="alert alert-success">
                    <i class="fa-solid fa-check"></i> Vous avez déjà payé cette formation.
                </div>
                <a href="{{ route('cours.showByFormation', $formation->id) }}" class="btn btn-primary">
                    <i class="fa-solid fa-book-open"></i> Voir les cours
                </a>
            @else
                <p class="text-muted">Choisissez votre méthode de paiement pour accéder aux cours :</p>

                <form action="{{ route('payment.mobile', $formation->id) }}" method="POST" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fa-solid fa-mobile-screen-button"></i> Payer avec MTN Mobile Money
                    </button>
                </form>

                <form action="{{ route('payment.orange', $formation->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-warning">
                        <i class="fa-solid fa-wallet"></i> Payer avec Orange Money
                    </button>
                </form>
            @endif
        </div>
    @endif
</div>
@endsection
