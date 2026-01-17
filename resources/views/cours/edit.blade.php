@extends('layouts.app')

@section('title', 'Éditer un Cours')

@section('content')
<div class="container">
    <h1>Éditer le cours : {{ $cours->titre }}</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('cours.update', $cours) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="titre">Titre du cours</label>
            <input type="text" id="titre" name="titre" value="{{ old('titre', $cours->titre) }}" required>
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description', $cours->description) }}</textarea>
        </div>

        <div>
            <label for="formation_id">Formation associée</label>
            <select id="formation_id" name="formation_id" required>
                @foreach($formations as $formation)
                    <option value="{{ $formation->id }}" {{ $formation->id == $cours->formation_id ? 'selected' : '' }}>
                        {{ $formation->titre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Mettre à jour</button>
    </form>
</div>
@endsection
