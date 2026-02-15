@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center text-primary mb-4"><i class="fas fa-clipboard-list"></i> Détails de l'Évaluation Initiale</h2>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-info text-white text-center">
                    <h5><i class="fas fa-stethoscope"></i> Informations de l'Évaluation</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Date d'Évaluation -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Date d'Évaluation</h6>
                                <p class="fw-bold">{{ \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <!-- État Général -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-user-md"></i> État Général</h6>
                                <p class="fw-bold">{{ $evaluation->etat_general }}</p>
                            </div>
                        </div>
                        <!-- Tension Artérielle -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-heartbeat"></i> Tension Artérielle</h6>
                                <p class="fw-bold">{{ $evaluation->tension_arterielle }}</p>
                            </div>
                        </div>
                        <!-- Fréquence Cardiaque -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-heart"></i> Fréquence Cardiaque</h6>
                                <p class="fw-bold">{{ $evaluation->frequence_cardiaque }}</p>
                            </div>
                        </div>
                        <!-- Fréquence Respiratoire -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-lungs"></i> Fréquence Respiratoire</h6>
                                <p class="fw-bold">{{ $evaluation->frequence_respiratoire }}</p>
                            </div>
                        </div>
                        <!-- Température Corporelle -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-thermometer-half"></i> Température Corporelle</h6>
                                <p class="fw-bold">{{ $evaluation->temperature_corporelle }} °C</p>
                            </div>
                        </div>
                        <!-- Saturation en Oxygène -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-tint"></i> Saturation en Oxygène</h6>
                                <p class="fw-bold">{{ $evaluation->saturation_o2 }}%</p>
                            </div>
                        </div>
                        <!-- Douleur -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-exclamation-triangle"></i> Douleur (0-10)</h6>
                                <p class="fw-bold">{{ $evaluation->douleur_eva }}</p>
                            </div>
                        </div>
                        <!-- État Psychologique -->
                        <div class="col-md-12">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-brain"></i> État Psychologique</h6>
                                <p class="fw-bold">{{ $evaluation->etat_psychologique }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.evaluation_initiale.index') }}" class="btn btn-secondary">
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
        border-left: 5px solid #17a2b8;
        border-radius: 10px;
    }

    .text-secondary {
        font-weight: bold;
        color: #6c757d !important;
    }

    .btn i {
        margin-right: 0.5rem;
    }

    .shadow-sm {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
    }
</style>

@endsection
