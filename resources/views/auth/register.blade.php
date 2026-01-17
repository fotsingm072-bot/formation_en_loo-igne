@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="register-wrapper">
    <div class="register-container">
        <h1>Créer un compte</h1>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <ul class="error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Nom" value="{{ old('name') }}" required>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
            <button type="submit">S’inscrire</button>
       
 <select name="role" required>
     <option value="">Choisir un profil</option>
    <option value="apprenant">Apprenant</option>
    <option value="formateur">Formateur</option>
</select>

        <p>Vous avez déjà un compte ? <a href="{{ route('login') }}">Connectez-vous</a></p>
        
    </div>
</div>
 </form>
@endsection
