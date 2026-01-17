@extends('layouts.app')

@section('title', 'Modifier le cours')

@section('content')
<div class="container mt-4 form-wrapper">
    <h1><i class="fa-solid fa-pen"></i> Modifier le cours</h1>

    <form action="{{ route('coursFormation.update', $cours->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="titre" class="form-label">Titre du cours</label>
            <input type="text" name="titre" id="titre" class="form-control" value="{{ $cours->titre }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control">{{ $cours->description }}</textarea>
        </div>

        <div class="mb-3">
            <label for="formation_id" class="form-label">Formation</label>
            <select name="formation_id" id="formation_id" class="form-select" required>
                <option value="">-- Sélectionnez --</option>
                @foreach($formations as $f)
                    <option value="{{ $f->id }}" @if($f->id == $cours->formation_id) selected @endif>{{ $f->titre }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jour" class="form-label">Jour</label>
            <input type="text" name="jour" id="jour" class="form-control" value="{{ $cours->jour }}">
        </div>

        <div class="row mb-4">
            <div class="col">
                <label for="heure_debut" class="form-label">Heure début</label>
                <input type="time" name="heure_debut" id="heure_debut" class="form-control" value="{{ $cours->heure_debut }}">
            </div>
            <div class="col">
                <label for="heure_fin" class="form-label">Heure fin</label>
                <input type="time" name="heure_fin" id="heure_fin" class="form-control" value="{{ $cours->heure_fin }}">
            </div>
        </div>

        <!-- Bouton centré -->
        <div class="btn-container">
            <button class="btn btn-warning">
                <i class="fa-solid fa-pen"></i> Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection

@section('styles')
<style>
/* Wrapper du formulaire */
.form-wrapper {
    max-width: 700px;
    margin: 50px auto; /* centre horizontal + espace en haut */
    padding: 25px;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    align-items: center; /* centre tous les éléments horizontalement */
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Titre du formulaire */
.form-wrapper h1 {
    font-size: 2rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #1e293b;
    font-weight: 700;
}

/* Labels */
.form-wrapper .form-label {
    font-weight: 600;
    color: #334155;
    font-size: 0.95rem;
    margin-bottom: 8px;
}

/* Champs inputs, select et textarea */
.form-wrapper .form-control,
.form-wrapper .form-select,
.form-wrapper textarea.form-control {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
}

.form-wrapper .form-control:focus,
.form-wrapper .form-select:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 8px rgba(37, 99, 235, 0.3);
}

/* Textarea hauteur */
.form-wrapper textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

/* Conteneur du bouton centré */
.btn-container {
    display: flex;
    justify-content: center; /* centre le bouton horizontalement */
    margin-top: 20px;
}

/* Bouton stylé */
.btn-warning {
    background: linear-gradient(135deg, #f97316, #fb923c);
    color: #fff;
    font-weight: 600;
    padding: 12px 25px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.btn-warning:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* Responsive */
@media (max-width: 576px) {
    .form-wrapper {
        padding: 20px;
    }
    .btn-warning {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection
