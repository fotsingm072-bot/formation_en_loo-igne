@extends('layouts.app')

@section('title', $cours->titre)

@section('content')
<div class="cours-page container">

    {{-- Breadcrumb --}}
    <div class="breadcrumb mb-3">
        <a href="{{ auth()->user()->isApprenant() ? route('cours.index') : route('coursFormation.index') }}">
            <i class="fa-solid fa-arrow-left"></i> Retour aux cours
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @php $user = auth()->user(); @endphp

    {{-- En-tête du cours --}}
    <div class="cours-detail-header">
        <div class="cours-info">
            <span class="formation-badge">{{ $cours->formation->titre }}</span>
            <h1>{{ $cours->titre }}</h1>
            <div class="cours-meta-detail">
                <div class="meta-item">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>Formateur : <strong>{{ $cours->formateur->name }}</strong></span>
                </div>
                @if($cours->jour)
                    <div class="meta-item">
                        <i class="fa-solid fa-calendar"></i>
                        <span>{{ $cours->jour }}</span>
                    </div>
                @endif
                @if($cours->heure_debut && $cours->heure_fin)
                    <div class="meta-item">
                        <i class="fa-solid fa-clock"></i>
                        <span>{{ $cours->heure_debut }} - {{ $cours->heure_fin }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="cours-content-layout">

        {{-- Contenu principal --}}
        <div class="cours-main-content">

            {{-- === Apprenant === --}}
            @if($user->isApprenant())

                {{-- Description --}}
                @if($cours->description)
                <section class="content-section">
                    <h2><i class="fa-solid fa-info-circle"></i> Description</h2>
                    <div class="description-box">
                        {!! nl2br(e($cours->description)) !!}
                    </div>
                </section>
                @endif
                {{-- Section Ressources et Support de cours --}}
<section class="content-section">
    <h2><i class="fa-solid fa-folder-open"></i> Supports et Ressources du cours</h2>
    
    {{-- Ancien système : Support unique --}}
    @if($cours->support_path)
    <div class="alert alert-info mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div class="support-info d-flex align-items-center">
                <i class="fa-solid fa-file-{{ $cours->support_type == 'pdf' ? 'pdf' : 'archive' }} fa-2x me-3"></i>
                <div>
                    <p class="mb-0"><strong>Document principal disponible</strong></p>
                    <small>Type : {{ strtoupper($cours->support_type ?? 'fichier') }} 
                        @if($cours->support_size)
                            | Taille : {{ number_format($cours->support_size / 1024, 2) }} KB
                        @endif
                    </small>
                </div>
            </div>
            <a href="{{ route('apprenant.cours.telecharger', $cours->id) }}" 
               class="btn btn-primary" target="_blank">
                <i class="fa-solid fa-download"></i> Télécharger
            </a>
        </div>
    </div>
    @endif

    {{-- Nouveau système : Ressources multiples --}}
    @if($cours->ressources && $cours->ressources->count() > 0)
        
        {{-- Documents PDF --}}
        @php
            $pdfs = $cours->ressources->where('type', 'pdf');
        @endphp
        
        @if($pdfs->count() > 0)
        <h5 class="mt-4 mb-3"><i class="fa-solid fa-file-pdf text-danger"></i> Documents PDF</h5>
        <div class="row">
            @foreach($pdfs as $pdf)
            <div class="col-md-6 mb-3">
                <div class="card border-danger">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <i class="fa-solid fa-file-pdf fa-3x text-danger me-3"></i>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $pdf->titre }}</h6>
                                @if($pdf->description)
                                <p class="text-muted small mb-2">{{ $pdf->description }}</p>
                                @endif
                                <p class="mb-2">
                                    <span class="badge bg-secondary">{{ $pdf->taille_formatee }}</span>
                                    @if($pdf->est_gratuit)
                                        <span class="badge bg-success">Gratuit</span>
                                    @endif
                                </p>
                                <a href="{{ route('ressources.download', $pdf->id) }}" 
                                   class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-download"></i> Télécharger
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Vidéos --}}
        @php
            $videos = $cours->ressources->where('type', 'video');
        @endphp
        
        @if($videos->count() > 0)
        <h5 class="mt-4 mb-3"><i class="fa-solid fa-video text-primary"></i> Vidéos de cours</h5>
        <div class="row">
            @foreach($videos as $video)
            <div class="col-md-6 mb-3">
                <div class="card border-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <i class="fa-solid fa-video fa-3x text-primary me-3"></i>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $video->titre }}</h6>
                                @if($video->description)
                                <p class="text-muted small mb-2">{{ $video->description }}</p>
                                @endif
                                <p class="mb-2">
                                    <span class="badge bg-secondary">{{ $video->taille_formatee }}</span>
                                    @if($video->est_gratuit)
                                        <span class="badge bg-success">Gratuit</span>
                                    @endif
                                </p>
                                <div class="btn-group">
                                    <a href="{{ route('ressources.download', $video->id) }}" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-download"></i> Télécharger
                                    </a>
                                    @if(Storage::exists($video->fichier))
                                    <button type="button" 
                                            class="btn btn-info btn-sm" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#videoModal{{ $video->id }}">
                                        <i class="fa-solid fa-play"></i> Lire
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal pour lire la vidéo --}}
            <div class="modal fade" id="videoModal{{ $video->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $video->titre }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <video controls style="width: 100%; max-height: 500px;">
                                <source src="{{ Storage::url($video->fichier) }}" type="video/mp4">
                                Votre navigateur ne supporte pas la lecture de vidéos.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Autres fichiers --}}
        @php
            $autres = $cours->ressources->where('type', 'autre');
        @endphp
        
        @if($autres->count() > 0)
        <h5 class="mt-4 mb-3"><i class="fa-solid fa-file text-secondary"></i> Autres ressources</h5>
        <div class="list-group">
            @foreach($autres as $autre)
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-file text-secondary fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">{{ $autre->titre }}</h6>
                        <small class="text-muted">
                            {{ $autre->taille_formatee }}
                            @if($autre->est_gratuit)
                                <span class="badge bg-success ms-2">Gratuit</span>
                            @endif
                        </small>
                    </div>
                </div>
                <a href="{{ route('ressources.download', $autre->id) }}" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-download"></i> Télécharger
                </a>
            </div>
            @endforeach
        </div>
        @endif

    @elseif(!$cours->support_path)
        {{-- Aucune ressource disponible --}}
        <div class="alert alert-warning">
            <i class="fa-solid fa-exclamation-triangle"></i> 
            Aucun support ou ressource n'est encore disponible pour ce cours.
        </div>
    @endif
</section>

                {{-- Questions & Réponses --}}
                <section class="content-section">
                    <h2><i class="fa-solid fa-comments"></i> Questions & Réponses</h2>

                    {{-- Formulaire pour poser une question --}}
                    <div class="question-form-box">
                        <h3>Poser une question au formateur</h3>
                        <form action="{{ route('apprenant.cours.question', $cours->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <textarea name="question" class="form-control" rows="4" placeholder="Posez votre question ici..." required></textarea>
                                @error('question')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-check my-2">
                                <input type="checkbox" name="is_public" class="form-check-input" checked>
                                <label class="form-check-label">Rendre ma question visible aux autres apprenants</label>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-paper-plane"></i> Envoyer
                            </button>
                        </form>
                    </div>

                    {{-- Liste des questions --}}
                    <div class="questions-list mt-4">
                        <h3>Questions et réponses ({{ $questions->count() }})</h3>
                        @forelse($questions as $question)
                            <div class="question-item {{ $question->estRepondu() ? 'repondu' : 'en-attente' }}">
                                <div class="question-header d-flex justify-content-between">
                                    <strong>{{ $question->apprenant->name }}</strong>
                                    <span class="status-badge {{ $question->estRepondu() ? 'repondu' : 'en-attente' }}">
                                        {{ $question->estRepondu() ? 'Répondu' : 'En attente' }}
                                    </span>
                                </div>
                                <p><strong>Q:</strong> {{ $question->question }}</p>
                                @if($question->estRepondu())
                                    <div class="reponse-content">
                                        <p><strong>R:</strong> {{ $question->reponse }}</p>
                                        <small>{{ $question->repondu_at->diffForHumans() }}</small>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p>Aucune question pour le moment.</p>
                        @endforelse
                    </div>
                </section>

            @endif

            {{-- === Formateur === --}}
            @if($user->isFormateur())

                <section class="content-section">
                    <h2><i class="fa-solid fa-comments"></i> Questions posées par les apprenants</h2>
                    @forelse($questions as $question)
                        <div class="question-item {{ $question->estRepondu() ? 'repondu' : 'en-attente' }}">
                            <div class="question-header d-flex justify-content-between">
                                <strong>{{ $question->apprenant->name }}</strong>
                                <span class="status-badge {{ $question->estRepondu() ? 'repondu' : 'en-attente' }}">
                                    {{ $question->estRepondu() ? 'Répondu' : 'En attente' }}
                                </span>
                            </div>
                            <p><strong>Q:</strong> {{ $question->question }}</p>

                            {{-- Formulaire pour répondre --}}
                            @if(!$question->estRepondu())
                                <form action="{{ route('formateur.cours.reponse', $question->id) }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <textarea name="reponse" class="form-control" rows="3" placeholder="Répondre à la question..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-sm mt-2">
                                        <i class="fa-solid fa-reply"></i> Répondre
                                    </button>
                                </form>
                            @else
                                <div class="reponse-content">
                                    <p><strong>R:</strong> {{ $question->reponse }}</p>
                                    <small>{{ $question->repondu_at->diffForHumans() }}</small>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p>Aucune question pour le moment.</p>
                    @endforelse
                </section>

            @endif

        </div>

        {{-- Sidebar --}}
        <aside class="cours-sidebar">
            <div class="sidebar-card">
                <h3>Informations</h3>
                <ul class="info-list">
                    <li><i class="fa-solid fa-graduation-cap"></i> Formation : {{ $cours->formation->titre }}</li>
                    <li><i class="fa-solid fa-user-tie"></i> Formateur : {{ $cours->formateur->name }}</li>
                    @if($cours->jour)
                        <li><i class="fa-solid fa-calendar"></i> Jour : {{ $cours->jour }}</li>
                    @endif
                    @if($cours->heure_debut && $cours->heure_fin)
                        <li><i class="fa-solid fa-clock"></i> Horaire : {{ $cours->heure_debut }} - {{ $cours->heure_fin }}</li>
                    @endif
                </ul>
            </div>

            <div class="sidebar-card">
                <h3>Statistiques</h3>
                <div class="stats-grid">
                    <div class="stat-item">
                        <i class="fa-solid fa-comments"></i>
                        <div>
                            <strong>{{ $questions->count() }}</strong>
                            <small>Questions</small>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fa-solid fa-check-circle"></i>
                        <div>
                            <strong>{{ $questions->where('reponse', '!=', null)->count() }}</strong>
                            <small>Répondues</small>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

    </div>
</div>

<style>
.cours-detail-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px 30px;
    border-radius: 15px;
    margin-bottom: 30px;
}
.cours-meta-detail { display: flex; gap: 30px; margin-top: 20px; flex-wrap: wrap; }
.cours-content-layout { display: grid; grid-template-columns: 1fr 350px; gap: 30px; }
.content-section { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); margin-bottom: 25px; }
.content-section h2 { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; color: #333; }
.description-box { padding: 20px; background: #f8f9fa; border-radius: 8px; line-height: 1.6; }
.support-box { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #f8f9fa; border-radius: 8px; }
.support-info { display: flex; align-items: center; gap: 15px; }
.support-info i { font-size: 2.5rem; color: #667eea; }
.question-form-box { background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 30px; }
.questions-list .question-item { background: white; border: 2px solid #e9ecef; border-radius: 10px; padding: 20px; margin-bottom: 20px; }
.question-item.repondu { border-left: 4px solid #28a745; }
.question-item.en-attente { border-left: 4px solid #ffc107; }
.question-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
.status-badge { padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; }
.status-badge.repondu { background: #d4edda; color: #155724; }
.status-badge.en-attente { background: #fff3cd; color: #856404; }
.reponse-content { padding: 15px; background: #e7f3ff; border-radius: 8px; border-left: 4px solid #667eea; margin-top: 10px; }
.cours-sidebar { position: sticky; top: 20px; height: fit-content; }
.sidebar-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); margin-bottom: 20px; }
.stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
.stat-item { display: flex; align-items: center; gap: 10px; padding: 15px; background: #f8f9fa; border-radius: 8px; }
.stat-item i { font-size: 1.5rem; color: #667eea; }
.info-list { list-style: none; padding: 0; }
.info-list li { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
.info-list li:last-child { border-bottom: none; }
.info-list i { color: #667eea; }
@media(max-width:1024px){.cours-content-layout{grid-template-columns:1fr;}}
</style>
@endsection
