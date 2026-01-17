<!-- resources/views/formations/create.blade.php -->
@extends('layouts.app')

@section('title', 'Créer une Formation')

@section('content')
<div class="container">
    <h1>Créer une formation</h1>

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('formations.store') }}" method="POST">
        @csrf
        <label>Titre</label><br>
        <input type="text" name="titre" required><br><br>

        <label>Description</label><br>
        <textarea name="description"></textarea><br><br>

        <button type="submit">Créer</button>
    </form>
</div>
@endsection
