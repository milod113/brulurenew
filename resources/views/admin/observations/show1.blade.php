@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Patient Header -->
    <div class="patient-header bg-primary text-white rounded-lg p-4 mb-4 shadow">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-user-injured me-2"></i>
                    {{ $observation->hospitalisation->patient->nom }} {{ $observation->hospitalisation->patient->prenom }}
                </h2>
                <p class="mb-0">
                    <i class="fas fa-hospital me-1"></i> Hospitalisation #{{ $observation->hospitalisation->hospitalisation_id }}
                </p>
            </div>
            <div class="text-end">
                <a href="#"
                   class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Retour au dossier
                </a>
            </div>
        </div>
    </div>

    <!-- Observation Navigation -->
    <div class="observation-nav d-flex justify-content-between mb-4">
        @if($previousObservation)
        <a href="{{ route('admin.observations.show', $previousObservation->id) }}"
           class="btn btn-outline-primary">
            <i class="fas fa-chevron-left me-2"></i> Observation précédente
        </a>
        @else
        <span class="btn btn-outline-secondary disabled">
            <i class="fas fa-chevron-left me-2"></i> Observation précédente
        </span>
        @endif

        <span class="badge bg-info align-self-center">
            Observation {{ $currentIndex + 1 }} sur {{ $totalObservations }}
        </span>

        @if($nextObservation)
        <a href="{{ route('admin.observations.show', $nextObservation->id) }}"
           class="btn btn-outline-primary">
            Observation suivante <i class="fas fa-chevron-right ms-2"></i>
        </a>
        @else
        <span class="btn btn-outline-secondary disabled">
            Observation suivante <i class="fas fa-chevron-right ms-2"></i>
        </span>
        @endif
    </div>

    <!-- Current Observation Card -->
    <div class="card observation-card shadow-lg mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0 text-primary">
                <i class="fas fa-file-medical me-2"></i>
                {{ $observation->titre_observation }}
            </h3>
            <div class="text-muted">
                <i class="far fa-calendar-alt me-1"></i>
                {{ $observation->datetime }}
            </div>
        </div>
        <div class="card-body">
            <div class="observation-content p-3 bg-light rounded">
                {!! nl2br(e($observation->observation)) !!}
            </div>

            <div class="mt-4 pt-3 border-top">
                <p class="text-muted mb-2">
                    <i class="fas fa-user-md me-1"></i>
                    <strong>Médecin:</strong> {{ $observation->user->name }}
                </p>
                <p class="text-muted mb-0">
                    <i class="fas fa-clock me-1"></i>
                    <strong>Créé le:</strong> {{ $observation->created_at }}
                    @if($observation->created_at != $observation->updated_at)
                    | <strong>Modifié le:</strong> {{ $observation->updated_at }}
                    @endif
                </p>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end">
            <div class="btn-group">
                <a href="#"
                   class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Modifier
                </a>
                <form action="{{ route('admin.observations.destroy', $observation->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn btn-danger"
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette observation?')">
                        <i class="fas fa-trash me-1"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- All Observations List -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h4 class="mb-0">
                <i class="fas fa-list me-2"></i>
                Toutes les observations pour ce patient
            </h4>
        </div>
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @foreach($allObservations as $obs)
                <a href="{{ route('admin.observations.show', $obs->id) }}"
                   class="list-group-item list-group-item-action {{ $obs->id == $observation->id ? 'active' : '' }}">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $obs->titre_observation }}</strong>
                            <div class="text-muted small">
                                {{ Str::limit($obs->observation, 80, '...') }}
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-{{ $obs->id == $observation->id ? 'light text-dark' : 'secondary' }}">
                                {{ $obs->datetime }}
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
    .patient-header {
        background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
    }

    .observation-card {
        border: none;
        border-radius: 10px;
    }

    .observation-content {
        white-space: pre-wrap;
        line-height: 1.8;
        font-size: 1.05rem;
    }

    .observation-nav .badge {
        font-size: 1rem;
        padding: 0.5em 0.75em;
    }

    .list-group-item.active {
        background-color: #3a7bd5;
        border-color: #3a7bd5;
    }

    .list-group-item:hover:not(.active) {
        background-color: #f8f9fa;
    }

    @media (max-width: 768px) {
        .observation-nav {
            flex-direction: column;
            gap: 1rem;
        }

        .observation-nav .badge {
            order: -1;
        }
    }
</style>
@endsection
