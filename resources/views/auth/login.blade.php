@extends('layouts.app')

@section('title', 'Connexion')

@section('content')

@if(session('error'))
    <div class="alert-auth">
        <span class="lock-icon">🔒</span>
        <span>{{ session('error') }}</span>
    </div>
@endif


<div class="login-wrapper">
    <div class="login-container">
        <h2>Connexion</h2>

        @if (session('success'))
            <p style="color:green">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <p style="color:red">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Email</label><br>
            <input type="email" name="email" required><br><br>

            <label>Mot de passe</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Se connecter</button>
        </form>

        <p>Vous n'avez pas encore de compte ? <a href="{{ route('register') }}">S’inscrire</a></p>
    </div>
</div>
@endsection
