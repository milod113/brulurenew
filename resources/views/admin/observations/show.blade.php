@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header with back button -->
            <div class="d-flex align-items-center mb-5">
                <a href="{{ route('admin.observations.index') }}" class="btn btn-outline-primary rounded-circle me-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="mb-0">Détails de l'Observation Médicale</h2>
            </div>

            <!-- Patient Card -->
            <div class="card patient-card mb-4 border-0 shadow-lg">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-user-injured me-2"></i>
                        Informations du Patient
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Nom complet:</strong> {{ $observation->hospitalisation->patient->nom }} {{ $observation->hospitalisation->patient->prenom }}</p>
                            <p class="mb-2"><strong>Hospitalisation ID:</strong> <span class="badge bg-info">{{ $observation->hospitalisation->hospitalisation_id }}</span></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Médecin traitant:</strong> {{ $observation->user->name }}</p>
                            <p class="mb-0"><strong>Date de l'observation:</strong> <span class="text-primary">{{ \Carbon\Carbon::parse($observation->datetime)->format('d/m/Y H:i') }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Observation Details Card -->
            <div class="card observation-card border-0 shadow-lg">
                <div class="card-header bg-success text-white py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-file-medical me-2"></i>
                        Détails de l'Observation
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="text-primary">{{ $observation->titre_observation }}</h5>
                        <div class="observation-content p-3 bg-light rounded">
                            {!! nl2br(e($observation->observation)) !!}
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-icon bg-primary">
                                <i class="fas fa-calendar-check text-white"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Créé le</h6>
                                <p>{{ \Carbon\Carbon::parse($observation->created_at)->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-icon bg-success">
                                <i class="fas fa-sync-alt text-white"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Mis à jour le</h6>
                                <p>{{ \Carbon\Carbon::parse($observation->updated_at)->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between mt-4">
                <a href="#" class="btn btn-warning px-4 py-2">
                    <i class="fas fa-edit me-2"></i> Modifier
                </a>
                <a href="{{ route('admin.observations.index') }}" class="btn btn-outline-secondary px-4 py-2">
                    <i class="fas fa-list me-2"></i> Retour à la Liste
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Styles */
    body {
        background-color: #f8fafc;
    }

    .patient-card, .observation-card {
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .patient-card:hover, .observation-card:hover {
        transform: translateY(-5px);
    }

    .card-header {
        font-weight: 600;
    }

    .observation-content {
        line-height: 1.8;
        font-size: 1.05rem;
        white-space: pre-wrap;
    }

    .btn-outline-primary {
        border-width: 2px;
    }

    /* Timeline Styles */
    .timeline {
        position: relative;
        padding-left: 50px;
        margin-top: 30px;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 20px;
    }

    .timeline-icon {
        position: absolute;
        left: -50px;
        top: 0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .timeline-content {
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .timeline-content h6 {
        color: #495057;
        margin-bottom: 5px;
        font-weight: 600;
    }

    .timeline-content p {
        color: #6c757d;
        margin-bottom: 0;
    }

    /* Button Styles */
    .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
        font-weight: 500;
    }

    .btn-warning:hover {
        background-color: #e0a800;
        border-color: #d39e00;
    }

    .btn-outline-secondary {
        border-width: 2px;
        font-weight: 500;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-header h4 {
            font-size: 1.2rem;
        }

        .observation-content {
            font-size: 1rem;
        }
    }
</style>
@endsection
