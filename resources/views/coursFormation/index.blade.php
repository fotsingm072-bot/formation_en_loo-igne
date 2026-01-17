@extends('layouts.app')

@section('title', 'Mes cours')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4"><i class="fa-solid fa-book"></i> Mes cours</h1>

    @if(session('success'))
        <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger"><i class="fa-solid fa-exclamation-triangle"></i> {{ session('error') }}</div>
    @endif

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Total Cours</h6>
                            <h3 class="mb-0 mt-2">{{ $cours->count() }}</h3>
                        </div>
                        <i class="fa-solid fa-book fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Formations</h6>
                            <h3 class="mb-0 mt-2">{{ $cours->pluck('formation')->unique('id')->count() }}</h3>
                        </div>
                        <i class="fa-solid fa-graduation-cap fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Cours Actifs</h6>
                            <h3 class="mb-0 mt-2">{{ $cours->where('statut', 'actif')->count() }}</h3>
                        </div>
                        <i class="fa-solid fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">En Brouillon</h6>
                            <h3 class="mb-0 mt-2">{{ $cours->where('statut', 'brouillon')->count() }}</h3>
                        </div>
                        <i class="fa-solid fa-edit fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-5 mb-3 mb-md-0">
                    <label class="form-label"><i class="fa-solid fa-search"></i> Rechercher</label>
                    <input type="text" 
                           id="searchInput" 
                           class="form-control" 
                           placeholder="Rechercher un cours...">
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="form-label"><i class="fa-solid fa-filter"></i> Statut</label>
                    <select id="statutFilter" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="actif">Actif</option>
                        <option value="inactif">Inactif</option>
                        <option value="brouillon">Brouillon</option>
                    </select>
                </div>
                @if(Auth::user()->isAdmin())
                <div class="col-md-4">
                    <label class="form-label"><i class="fa-solid fa-graduation-cap"></i> Formation</label>
                    <select id="formationFilter" class="form-select">
                        <option value="">Toutes les formations</option>
                        @foreach($cours->pluck('formation')->unique('id')->sortBy('titre') as $formation)
                            @if($formation)
                            <option value="{{ $formation->id }}">{{ $formation->titre }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
        </div>
    </div>

    <a href="{{ route('coursFormation.create') }}" class="btn btn-success mb-3">
        <i class="fa-solid fa-plus"></i> Ajouter un cours
    </a>

    @if($cours->count())
        <div class="row" id="coursContainer">
            @foreach($cours as $c)
                <div class="col-md-4 mb-4 cours-card" 
                     data-titre="{{ strtolower($c->titre) }}"
                     data-statut="{{ $c->statut }}"
                     data-formation="{{ $c->formation_id ?? '' }}">
                    <div class="card h-100 shadow-sm d-flex flex-column">
                        <!-- Image du cours -->
                        @if($c->image)
                        <img src="{{ asset('storage/' . $c->image) }}" 
                             class="card-img-top" 
                             alt="{{ $c->titre }}" 
                             style="height: 200px; object-fit: cover;">
                        @else
                        <div class="card-img-top bg-gradient-primary d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fa-solid fa-book fa-5x text-white opacity-50"></i>
                        </div>
                        @endif

                        <!-- Badge statut -->
                        <div class="position-absolute top-0 end-0 m-2">
                            @if($c->statut == 'actif')
                                <span class="badge bg-success">Actif</span>
                            @elseif($c->statut == 'inactif')
                                <span class="badge bg-danger">Inactif</span>
                            @else
                                <span class="badge bg-warning text-dark">Brouillon</span>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <i class="fa-solid fa-book-open text-primary"></i> {{ $c->titre }}
                            </h5>
                            
                            <p class="text-muted small">
                                {{ Str::limit($c->description ?? 'Pas de description', 100) }}
                            </p>

                            <!-- Formation -->
                            @if($c->formation)
                            <div class="mb-2 p-2 bg-light rounded">
                                <small>
                                    <i class="fa-solid fa-graduation-cap text-primary"></i> 
                                    <strong>{{ $c->formation->titre }}</strong>
                                </small>
                            </div>
                            @endif

                            <!-- Informations -->
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fa-solid fa-clock"></i> {{ $c->duree ?? 'Non défini' }}
                                    <span class="mx-2">|</span>
                                    <i class="fa-solid fa-sort-numeric-up"></i> Ordre: {{ $c->ordre ?? 'N/A' }}
                                </small>
                            </div>

                            @if($c->formateur)
                            <p class="small mb-2">
                                <i class="fa-solid fa-user text-secondary"></i> 
                                <strong>Formateur:</strong> {{ $c->formateur->name }}
                            </p>
                            @endif

                            <div class="mt-auto pt-2">
                                <div class="btn-group w-100" role="group">
                                    <a href="{{ route('coursFormation.show', $c->id) }}" 
                                       class="btn btn-primary btn-sm" 
                                       title="Voir les détails">
                                        <i class="fa-solid fa-eye"></i> Voir
                                    </a>
                                    <a href="{{ route('coursFormation.edit', $c->id) }}" 
                                       class="btn btn-warning btn-sm" 
                                       title="Modifier">
                                        <i class="fa-solid fa-pen"></i> Modifier
                                    </a>
                                    <button type="button" 
                                            class="btn btn-danger btn-sm" 
                                            onclick="confirmDelete({{ $c->id }})" 
                                            title="Supprimer">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                                
                                <form id="delete-form-{{ $c->id }}" 
                                      action="{{ route('coursFormation.destroy', $c->id) }}" 
                                      method="POST" 
                                      class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Message si aucun résultat après filtrage -->
        <div id="noResults" class="alert alert-info d-none">
            <i class="fa-solid fa-search"></i> Aucun cours trouvé avec ces critères. Essayez de modifier vos filtres.
        </div>

    @else
        <div class="alert alert-warning">
            <i class="fa-solid fa-exclamation-circle"></i> Aucun cours disponible.
        </div>
    @endif
</div>

<script>
// Fonction de confirmation de suppression
function confirmDelete(coursId) {
    if (confirm('Voulez-vous vraiment supprimer ce cours ?')) {
        document.getElementById('delete-form-' + coursId).submit();
    }
}

// Filtrage en temps réel
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const statutFilter = document.getElementById('statutFilter');
    const formationFilter = document.getElementById('formationFilter');
    const coursCards = document.querySelectorAll('.cours-card');
    const noResults = document.getElementById('noResults');

    function filterCours() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const statutValue = statutFilter ? statutFilter.value.toLowerCase() : '';
        const formationValue = formationFilter ? formationFilter.value : '';
        
        let visibleCount = 0;

        coursCards.forEach(card => {
            const titre = card.dataset.titre;
            const statut = card.dataset.statut;
            const formation = card.dataset.formation;

            const matchSearch = titre.includes(searchTerm);
            const matchStatut = !statutValue || statut === statutValue;
            const matchFormation = !formationValue || formation === formationValue;

            if (matchSearch && matchStatut && matchFormation) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Afficher/masquer le message "aucun résultat"
        if (noResults) {
            if (visibleCount === 0 && coursCards.length > 0) {
                noResults.classList.remove('d-none');
            } else {
                noResults.classList.add('d-none');
            }
        }
    }

    // Écouteurs d'événements
    if (searchInput) {
        searchInput.addEventListener('input', filterCours);
    }
    
    if (statutFilter) {
        statutFilter.addEventListener('change', filterCours);
    }
    
    if (formationFilter) {
        formationFilter.addEventListener('change', filterCours);
    }
});
</script>

<style>
.opacity-50 {
    opacity: 0.5;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #b8e7ebff 0%, #92d3d8ff 100%);
}

.card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.card-img-top {
    position: relative;
}

.btn-group .btn {
    flex: 1;
}
</style>
@endsection