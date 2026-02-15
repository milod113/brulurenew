@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4 text-blue"><i class="fas fa-fire"></i> Circonstance de la Brûlure</h2>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-danger text-white text-center">
                    <h5><i class="fas fa-info-circle"></i> Détails de la Brûlure</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-user"></i> Patient</h6>
                                <p class="fw-bold">{{ $brulure->hospitalisation->patient->nom }} {{ $brulure->hospitalisation->patient->prenom }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Date de l'Accident</h6>
                                <p class="fw-bold">{{ $brulure->date_accident->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-map-marker-alt"></i> Lieu de l'Accident</h6>
                                <p class="fw-bold">{{ ucfirst($brulure->lieu_accident) }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-exclamation-triangle"></i> Cause de la Brûlure</h6>
                                <p class="fw-bold">{{ ucfirst($brulure->cause_brulure) }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-user-shield"></i> Agent Responsable</h6>
                                <p class="fw-bold">{{ ucfirst($brulure->agent_responsable) }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-clock"></i> Durée d'Exposition (minutes)</h6>
                                <p class="fw-bold">{{ $brulure->duree_exposition }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-heartbeat"></i> Perte de Connaissance</h6>
                                <p class="fw-bold">{{ $brulure->perte_connaissance ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-first-aid"></i> Premiers Soins</h6>
                                <p class="fw-bold">{{ $brulure->premiers_soins }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-thermometer-half"></i> Refroidissement Appliqué</h6>
                                <p class="fw-bold">{{ $brulure->refroidissement ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-medkit"></i> Antiseptiques Utilisés</h6>
                                <p class="fw-bold">{{ $brulure->antiseptiques ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-band-aid"></i> Pansements d'Urgence Appliqués</h6>
                                <p class="fw-bold">{{ $brulure->pansements_urgence ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-comments"></i> Autres Gestes</h6>
                                <p class="fw-bold">{{ $brulure->autres_gestes }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.brulures.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour à la Liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
    }

    .container {
        max-width: 900px;
    }

    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        font-size: 1.2rem;
        font-weight: bold;
    }

    .small-card {
        border-left: 5px solid #dc3545; /* Red color for burn details */
        border-radius: 10px;
        margin-bottom: 1rem; /* Add margin between cards */
    }

    .text-secondary {
        font-weight: bold;
        color: #6c757d !important;
    }

    .text-blue {
        color: #6e9cce; /* Set the color to blue */
    }

    .btn i {
        margin-right: 0.5rem;
    }

    .shadow-sm {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
    }
</style>
@endsection
