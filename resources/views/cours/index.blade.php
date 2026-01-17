@extends('layouts.app')

@section('title', 'Mes Cours')

@section('content')
<div class="apprenant-page">

    <div class="page-header">
        <h1><i class="fa-solid fa-book"></i> Mes Cours</h1>
        <p>Accédez à tous les cours de vos formations</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

  @if($cours->isEmpty() && auth()->user()->isApprenant())
    <div class="alert alert-info">
        <i class="fa-solid fa-info-circle"></i>
        Aucun cours disponible pour le moment. Inscrivez-vous à une formation pour accéder aux cours.
    </div>
@elseif($cours->isNotEmpty())

   
        {{-- Filtrage par formation --}}
        <div class="formations-tabs">
            <button class="tab-btn active" data-formation="all">
                <i class="fa-solid fa-list"></i> Tous les cours ({{ $cours->count() }})
            </button>
            @foreach($formations as $formation)
                <button class="tab-btn" data-formation="{{ $formation->id }}">
                    {{ $formation->titre }} ({{ $cours->where('formation_id', $formation->id)->count() }})
                </button>
            @endforeach
        </div>

        {{-- Liste des cours --}}
        <div class="cours-grid">
            @foreach($cours as $c)
                <div class="cours-card" data-formation="{{ $c->formation_id }}">
                    <div class="cours-header">
                        <span class="formation-badge">{{ $c->formation->titre }}</span>
                        @if($c->jour)
                            <span class="jour-badge">{{ $c->jour }}</span>
                        @endif
                    </div>

                    <h3>{{ $c->titre }}</h3>
                    
                    @if($c->description)
                        <p class="cours-description">{{ Str::limit($c->description, 150) }}</p>
                    @endif

                    <div class="cours-meta">
                        <div class="meta-item">
                            <i class="fa-solid fa-user-tie"></i>
                            <span>{{ $c->formateur->name }}</span>
                        </div>
                        @if($c->heure_debut && $c->heure_fin)
                            <div class="meta-item">
                                <i class="fa-solid fa-clock"></i>
                                <span>{{ $c->heure_debut }} - {{ $c->heure_fin }}</span>
                            </div>
                        @endif
                        @if($c->support_path)
                            <div class="meta-item">
                                <i class="fa-solid fa-file"></i>
                                <span>Support disponible</span>
                            </div>
                        @endif
                    </div>

                    <div class="cours-actions">
                        <a href="{{ route('cours.show', $c->id) }}" class="btn btn-primary">
                            <i class="fa-solid fa-eye"></i> Voir le cours
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tab-btn');
    const cards = document.querySelectorAll('.cours-card');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const formationId = this.dataset.formation;
            
            // Activer le bon onglet
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // Filtrer les cours
            cards.forEach(card => {
                if (formationId === 'all' || card.dataset.formation === formationId) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<style>
.formations-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.tab-btn {
    padding: 10px 20px;
    border: 2px solid #ddd;
    background: white;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.tab-btn.active {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

.cours-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 25px;
}

.cours-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.cours-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.15);
}

.cours-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.formation-badge {
    background: #e3f2fd;
    color: #1976d2;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.jour-badge {
    background: #f3e5f5;
    color: #7b1fa2;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
}

.cours-card h3 {
    margin: 10px 0;
    color: #333;
}

.cours-description {
    color: #666;
    margin: 10px 0;
    line-height: 1.6;
}

.cours-meta {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin: 15px 0;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #555;
    font-size: 0.9rem;
}

.meta-item i {
    color: #667eea;
}

.cours-actions {
    margin-top: 15px;
}
</style>
@endsection