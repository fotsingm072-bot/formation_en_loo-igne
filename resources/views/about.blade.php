@extends('layouts.app')

@section('title', 'À propos')

@section('content')
<div class="about-container">

    <!-- HERO -->
    <section class="about-hero text-center mb-5">
        <h1>À propos de BTS Formation</h1>
        <p>{{ $mission }}</p>
    </section>

    <!-- VALEURS -->
    <section class="about-values mb-5">
        <h2>Nos valeurs</h2>
        <ul class="about-values-list">
            @foreach($valeurs as $valeur)
                <li class="about-value-item">{{ $valeur }}</li>
            @endforeach
        </ul>
    </section>

    <!-- ÉQUIPE / FORMATEURS -->
    <section class="about-team mb-5">
        <h2>Notre équipe de formateurs</h2>
        <div class="about-team-row">
            @forelse($formateurs as $formateur)
                <div class="about-team-member text-center">
                    <img src="{{ $formateur->photo ? asset('images/'.$formateur->photo) : asset('images/default-avatar.png') }}" 
                     alt="{{ $formateur->name }}" class="about-team-photo mb-2">
                    <h3 class="about-team-name">{{ $formateur->name }}</h3>
                    <p class="about-team-specialite">{{ $formateur->specialite ?? 'Spécialité non définie' }}</p>
                    <p class="about-team-formation">
                        <strong>Formation :</strong>
                        {{ optional($formations->firstWhere('formateur_id', $formateur->id))->titre ?? 'Aucune formation' }}
                    </p>
                </div>
            @empty
                <p>Aucun formateur enregistré.</p>
            @endforelse
        </div>
    </section>

    <!-- FORMATIONS DISPONIBLES -->
    <section class="about-formations mb-5">
        <h2>Formations disponibles</h2>
        <ul class="about-formations-list">
            @forelse($formations as $formation)
                <li class="about-formation-item">{{ $formation->titre }} - {{ $formation->description ?? 'Pas de description' }}</li>
            @empty
                <p>Aucune formation disponible pour le moment.</p>
            @endforelse
        </ul>
    </section>

    <!-- PARTENAIRES -->
    <section class="about-partners mb-5">
        <h2>Nos partenaires</h2>
        <ul class="about-partners-list">
            @foreach($partenaires as $partenaire)
                <li class="about-partner-item">{{ $partenaire }}</li>
            @endforeach
        </ul>
    </section>

    <!-- CTA -->
  <section class="about-cta">
    <div class="about-cta-badge">
        <h2>Prêt à commencer votre apprentissage ?</h2>
        <p>Rejoignez BTS Formation et développez vos compétences dès aujourd’hui.</p>

        <a href="{{ route('login') }}" class="about-cta-btn">
            Se connecter
        </a>
    </div>
</section>

@endsection
