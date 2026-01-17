@extends('layouts.app')

@section('title', 'Ajouter un cours')

@section('content')
<div class="container mt-4 add-course-wrapper">
    <h1><i class="fa-solid fa-plus"></i> Ajouter un cours</h1>

    <form action="{{ route('coursFormation.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="titre" class="form-label">Titre du cours</label>
            <input type="text" name="titre" id="titre" class="form-control" placeholder="Ex: Mathématiques avancées" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" placeholder="Entrez une description claire du cours"></textarea>
        </div>

        <div class="mb-3">
            <label for="formation_id" class="form-label">Formation</label>
            <select name="formation_id" id="formation_id" class="form-select" required>
                <option value="">-- Choisir une formation --</option>
                @foreach($formations as $formation)
                    <option value="{{ $formation->id }}">{{ $formation->titre }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jour" class="form-label">Jour</label>
            <input type="text" name="jour" id="jour" class="form-control" placeholder="Ex: Lundi">
        </div>

        <div class="row mb-4">
            <div class="col">
                <label for="heure_debut" class="form-label">Heure début</label>
                <input type="time" name="heure_debut" id="heure_debut" class="form-control">
            </div>
            <div class="col">
                <label for="heure_fin" class="form-label">Heure fin</label>
                <input type="time" name="heure_fin" id="heure_fin" class="form-control">
            </div>
        </div>

        <!-- Bouton centré -->
      <form action="..." method="POST">
    <!-- Champs -->

    <form action="..." method="POST">
    <!-- Champs -->

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        <button class="btn btn-success">
            <i class="fa-solid fa-plus"></i> Créer le cours
        </button>
    </div>
</form>

</form>

    </form>
</div>
@endsection

@section('styles')
<style>
/* Wrapper */
.add-course-wrapper {
    max-width: 700px;
    margin: auto;
    padding: 25px;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Titre */
.add-course-wrapper h1 {
    font-size: 2rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #1e293b;
    font-weight: 700;
}

/* Labels */
.add-course-wrapper .form-label {
    font-weight: 600;
    color: #334155;
    font-size: 0.95rem;
    margin-bottom: 8px;
}

/* Inputs et select */
.add-course-wrapper .form-control,
.add-course-wrapper .form-select {
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
}

.add-course-wrapper .form-control:focus,
.add-course-wrapper .form-select:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 8px rgba(37, 99, 235, 0.3);
}

/* Textarea */
.add-course-wrapper textarea.form-control {
    min-height: 120px;
    resize: vertical;
    font-size: 0.95rem;
}

/* Bouton centré */
.add-course-wrapper .btn-success {
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    font-weight: 600;
    padding: 12px 25px;
    border-radius: 12px;
    display: inline-flex;       /* pour aligner l’icône et le texte */
    align-items: center;
    gap: 8px;
    border: none;
    transition: all 0.3s ease;
}


.add-course-wrapper .btn-success:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* Responsive */
@media (max-width: 576px) {
    .add-course-wrapper {
        padding: 20px;
    }
    .add-course-wrapper h1 {
        font-size: 1.6rem;
    }
    .add-course-wrapper .btn-success {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection
