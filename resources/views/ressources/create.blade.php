@extends('layouts.app')

@section('title', 'Ajouter une ressource')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- En-tête -->
            <div class="card shadow-lg mb-4">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">
                        <i class="fa-solid fa-upload"></i> Ajouter une ressource
                    </h3>
                    <p class="mb-0 mt-2">
                        <i class="fa-solid fa-book-open"></i> Cours : <strong>{{ $cours->titre }}</strong>
                    </p>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <h5><i class="fa-solid fa-exclamation-triangle"></i> Erreurs de validation</h5>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ressources.store', $cours->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data"
                  id="formRessource">
                @csrf

                <div class="row">
                    <!-- Colonne gauche -->
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="fa-solid fa-info-circle"></i> Informations de base</h5>
                            </div>
                            <div class="card-body">
                                <!-- Titre -->
                                <div class="mb-3">
                                    <label class="form-label required">
                                        <i class="fa-solid fa-heading"></i> Titre de la ressource
                                    </label>
                                    <input type="text" 
                                           name="titre" 
                                           class="form-control form-control-lg" 
                                           value="{{ old('titre') }}" 
                                           placeholder="Ex: Chapitre 1 - Introduction"
                                           required>
                                    <small class="text-muted">Donnez un titre clair et descriptif</small>
                                </div>

                                <!-- Description -->
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fa-solid fa-align-left"></i> Description
                                    </label>
                                    <textarea name="description" 
                                              class="form-control" 
                                              rows="4"
                                              placeholder="Décrivez brièvement le contenu de cette ressource...">{{ old('description') }}</textarea>
                                </div>

                                <!-- Ordre -->
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fa-solid fa-sort"></i> Ordre d'affichage
                                    </label>
                                    <input type="number" 
                                           name="ordre" 
                                           class="form-control" 
                                           value="{{ old('ordre', $cours->ressources->count() + 1) }}" 
                                           min="0">
                                    <small class="text-muted">Plus le numéro est petit, plus la ressource apparaît en premier</small>
                                </div>

                                <!-- Accès gratuit -->
                                <div class="form-check form-switch mb-3">
                                    <input type="checkbox" 
                                           name="est_gratuit" 
                                           class="form-check-input" 
                                           id="estGratuit" 
                                           {{ old('est_gratuit') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="estGratuit">
                                        <i class="fa-solid fa-gift text-success"></i> 
                                        <strong>Accès gratuit</strong> (visible par tous, même sans inscription)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne droite -->
                    <div class="col-md-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="fa-solid fa-file-upload"></i> Fichier</h5>
                            </div>
                            <div class="card-body">
                                <!-- Type de fichier -->
                                <div class="mb-3">
                                    <label class="form-label required">
                                        <i class="fa-solid fa-folder-open"></i> Type de fichier
                                    </label>
                                    <select name="type" 
                                            id="typeRessource" 
                                            class="form-select form-select-lg" 
                                            required>
                                        <option value="">-- Sélectionner le type --</option>
                                        <option value="pdf" {{ old('type') == 'pdf' ? 'selected' : '' }}>
                                            📄 Document PDF
                                        </option>
                                        <option value="video" {{ old('type') == 'video' ? 'selected' : '' }}>
                                            🎥 Vidéo
                                        </option>
                                        <option value="autre" {{ old('type') == 'autre' ? 'selected' : '' }}>
                                            📎 Autre fichier
                                        </option>
                                    </select>
                                </div>

                                <!-- Upload fichier -->
                                <div class="mb-3">
                                    <label class="form-label required">
                                        <i class="fa-solid fa-cloud-upload-alt"></i> Choisir le fichier
                                    </label>
                                    <input type="file" 
                                           name="fichier" 
                                           id="fichier"
                                           class="form-control form-control-lg" 
                                           accept=".pdf,.mp4,.avi,.mov,.wmv" 
                                           required
                                           onchange="afficherInfoFichier(this)">
                                    
                                    <!-- Informations fichier -->
                                    <div id="infoFichier" class="mt-3" style="display: none;">
                                        <div class="alert alert-info">
                                            <h6><i class="fa-solid fa-file"></i> Fichier sélectionné :</h6>
                                            <p class="mb-0"><strong id="nomFichier"></strong></p>
                                            <p class="mb-0">Taille : <span id="tailleFichier"></span></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Formats acceptés -->
                                <div class="alert alert-warning">
                                    <h6><i class="fa-solid fa-info-circle"></i> Formats acceptés :</h6>
                                    <ul class="mb-0 small">
                                        <li><strong>PDF :</strong> .pdf</li>
                                        <li><strong>Vidéos :</strong> .mp4, .avi, .mov, .wmv</li>
                                        <li><strong>Taille maximale :</strong> 500 Mo</li>
                                    </ul>
                                </div>

                                <!-- Barre de progression -->
                                <div id="progressContainer" style="display: none;">
                                    <label class="form-label">Téléchargement en cours...</label>
                                    <div class="progress">
                                        <div id="progressBar" 
                                             class="progress-bar progress-bar-striped progress-bar-animated" 
                                             role="progressbar" 
                                             style="width: 0%">0%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('coursFormation.show', $cours->id) }}" class="btn btn-secondary btn-lg">
                                <i class="fa-solid fa-times"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-success btn-lg" id="btnSubmit">
                                <i class="fa-solid fa-save"></i> Enregistrer la ressource
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
   
// ===== Afficher les informations du fichier sélectionné =====
function afficherInfoFichier(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const tailleMo = (file.size / (1024 * 1024)).toFixed(2);
        
        document.getElementById('nomFichier').textContent = file.name;
        document.getElementById('tailleFichier').textContent = tailleMo + ' Mo';
        document.getElementById('infoFichier').style.display = 'block';
        document.getElementById('infoFichier').style.opacity = 0;
        
        // Animation fade-in
        let opacity = 0;
        const fadeIn = setInterval(() => {
            opacity += 0.05;
            document.getElementById('infoFichier').style.opacity = opacity;
            if (opacity >= 1) clearInterval(fadeIn);
        }, 20);
    }
}

// ===== Gestion de la soumission du formulaire avec barre de progression =====
document.getElementById('formRessource').addEventListener('submit', function(e) {
    const fichier = document.getElementById('fichier').files[0];
    
    if (fichier) {
        const tailleMo = fichier.size / (1024 * 1024);
        
        // Afficher la barre de progression pour les gros fichiers
        if (tailleMo > 10) {
            document.getElementById('progressContainer').style.display = 'block';
            document.getElementById('btnSubmit').disabled = true;
            
            // Simuler la progression (AJAX permettrait vraie progression)
            let progress = 0;
            const interval = setInterval(function() {
                progress += Math.floor(Math.random() * 8) + 5; // variation réaliste
                if (progress >= 100) {
                    progress = 100;
                    clearInterval(interval);
                }
                const progressBar = document.getElementById('progressBar');
                progressBar.style.width = progress + '%';
                progressBar.textContent = progress + '%';
            }, 200);
        }
    }
});

// ===== Icônes pulsantes =====
document.querySelectorAll('.fa-solid').forEach(icon => {
    icon.addEventListener('mouseenter', () => {
        icon.style.transform = 'scale(1.3) rotate(15deg)';
        icon.style.color = '#1e7e34';
    });
    icon.addEventListener('mouseleave', () => {
        icon.style.transform = 'scale(1) rotate(0deg)';
        icon.style.color = '#28a745';
    });
});

// ===== Boutons avec effet hover dynamique =====
document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('mouseenter', () => {
        btn.style.transform = 'translateY(-2px) scale(1.02)';
    });
    btn.addEventListener('mouseleave', () => {
        btn.style.transform = 'translateY(0) scale(1)';
    });
});

// ===== Animation douce des cartes =====
document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.transform = 'translateY(-6px)';
    });
    card.addEventListener('mouseleave', () => {
        card.style.transform = 'translateY(0)';
    });
});
// Afficher les informations du fichier sélectionné
function afficherInfoFichier(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const tailleMo = (file.size / (1024 * 1024)).toFixed(2);
        
        document.getElementById('nomFichier').textContent = file.name;
        document.getElementById('tailleFichier').textContent = tailleMo + ' Mo';
        document.getElementById('infoFichier').style.display = 'block';
    }
}

// Gestion de la soumission du formulaire avec barre de progression
document.getElementById('formRessource').addEventListener('submit', function(e) {
    const fichier = document.getElementById('fichier').files[0];
    
    if (fichier) {
        const tailleMo = fichier.size / (1024 * 1024);
        
        // Afficher la barre de progression pour les gros fichiers
        if (tailleMo > 10) {
            document.getElementById('progressContainer').style.display = 'block';
            document.getElementById('btnSubmit').disabled = true;
            
            // Simuler la progression (en réalité, nécessite AJAX pour vraie progression)
            let progress = 0;
            const interval = setInterval(function() {
                progress += 5;
                if (progress >= 95) {
                    clearInterval(interval);
                }
                document.getElementById('progressBar').style.width = progress + '%';
                document.getElementById('progressBar').textContent = progress + '%';
            }, 200);
        }
    }
});
</script>
<style>
/* ===== Fond de page type dashboard ===== */
body {
    font-family: 'Nunito', sans-serif;
    background: linear-gradient(160deg, #f0f2f7, #e6f0fa);
    color: #343a40;
    line-height: 1.6;
    transition: background 0.5s ease;
}

/* ===== Cartes ===== */
.card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.07);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
    background-color: #fff;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.15);
}

/* ===== Headers des cartes ===== */
.card-header {
    font-weight: 700;
    font-size: 1.2rem;
    color: #fff;
    padding: 18px 20px;
    border-radius: 20px 20px 0 0;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

/* Dégradés selon type de carte */
.card-header.bg-success { background: linear-gradient(135deg, #102916, #147e2d); }
.card-header.bg-light { background: #f8f9fa; color: #495057; }
.col-md-6:nth-child(1) .card { background: linear-gradient(135deg, #dff5e0, #e6f9eb); }
.col-md-6:nth-child(2) .card { background: linear-gradient(135deg, #e0f0ff, #d0ebff); }



/* ===== Inputs et textarea ===== */
.form-control, .form-select {
    border-radius: 14px;
    border: 1px solid #ced4da;
    box-shadow: inset 0 2px 8px rgba(0,0,0,0.06);
    transition: all 0.3s ease-in-out;
    font-size: 0.95rem;
}

.form-control:focus, .form-select:focus {
    border-color: #15d642;
    box-shadow: 0 0 10px rgba(40,167,69,0.3);
    outline: none;
    transform: scale(1.01);
}

/* ===== Boutons ===== */
.btn-lg {
    border-radius: 14px;
    font-weight: 700;
    padding: 0.85rem 1.6rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.btn-success {
    background: linear-gradient(135deg, #67d481, #218838);
    border-color: #218838;
    color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.btn-success:hover {
    background: linear-gradient(135deg, #218838, #1e7e34);
    border-color: #1e7e34;
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 6px 16px rgba(0,0,0,0.18);
}

.btn-secondary {
    background: linear-gradient(135deg, #6c757d, #5a6268);
    border-color: #5a6268;
    color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #5a6268, #495057);
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 6px 16px rgba(0,0,0,0.18);
}

/* ===== Alertes ===== */
.alert {
    border-radius: 16px;
    font-size: 0.95rem;
    padding: 1rem 1.25rem;
    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

/* ===== Barre de progression ===== */
.progress {
    height: 26px;
    border-radius: 16px;
    overflow: hidden;
    background: #e9ecef;
}

.progress-bar {
    font-weight: 600;
    font-size: 0.85rem;
    background: linear-gradient(135deg, #28a745, #1e7e34);
    transition: width 0.4s ease;
}

/* ===== Info fichier ===== */
#infoFichier {
    animation: fadeIn 0.4s ease-in-out;
    border-radius: 14px;
    background-color: #e9f5ee;
    padding: 14px 18px;
    box-shadow: inset 0 2px 8px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}

#infoFichier:hover {
    background-color: #dff5e0;
    transform: scale(1.02);
}

/* ===== Animations ===== */
@keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }

/* ===== Switch personnalisé ===== */
.form-check-input:checked {
    background-color: #28a745;
    border-color: #28a745;
}

/* ===== Petits détails ===== */
.small.text-muted {
    font-size: 0.8rem;
    color: #6c757d;
    font-style: italic;
}

/* ===== Icônes interactives ===== */
.fa-solid {
    margin-right: 6px;
    color: #28a745;
    transition: transform 0.3s ease, color 0.3s ease;
}

.fa-solid:hover {
    transform: scale(1.2) rotate(10deg);
    color: #1e7e34;
}

/* ===== Responsive ===== */
@media (max-width: 767px) { .col-md-6 { margin-bottom: 1rem; } }

/* ===== Options select hover ===== */
.form-select option:hover { background-color: #e9f5ee; }

/* ===== Labels et icônes ===== */
.form-label i { color: #28a745; margin-right: 6px; }

/* ===== Boutons avec icônes ===== */
.btn i { color: #fff; }

/* ===== Hover inputs ===== */
.form-control:hover, .form-select:hover { box-shadow: inset 0 2px 10px rgba(0,0,0,0.08); }
</style>


@endsection