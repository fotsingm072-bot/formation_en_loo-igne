@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

<!-- Affichage des infos si connecté -->
@if(Auth::check())
    <div class="user-info">
        <p>Bonjour, {{ Auth::user()->name }} !</p>
        <p>Email : {{ Auth::user()->email }}</p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Se déconnecter</button>
        </form>
        
    </div>
@endif


<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-overlay">
        <h1>Bienvenue au programme de cours et de formations en ligne</h1>
        <p>Apprenez, progressez et atteignez vos objectifs avec nos cours en ligne interactifs.</p>

        <!-- Bouton dynamique selon connexion -->
        <a href="{{ Auth::check() ? route('home') : route('register') }}" class="btn-primary">Commencer maintenant</a>
    </div>
</section>

<!-- POURQUOI NOUS CHOISIR -->
<section class="why">
    <h2>Pourquoi nous choisir ?</h2>
    <div class="features">
        <div class="feature">
            <h3>Formateurs Experts</h3>
            <p>Nos enseignants sont des professionnels expérimentés dans leurs domaines pour vous guider efficacement.</p>
        </div>
        <div class="feature">
            <h3>Flexibilité</h3>
            <p>Apprenez à votre rythme, où que vous soyez, avec notre plateforme accessible depuis tous les appareils.</p>
        </div>
        <div class="feature">
            <h3>Certifications</h3>
            <p>Recevez des certificats reconnus après avoir complété vos cours et progressez dans votre carrière.</p>
        </div>
    </div>
</section>

@endsection
