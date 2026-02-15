@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center text-primary mb-4"><i class="fas fa-user"></i> Détails du Patient</h2>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-info text-white text-center">
                    <h5><i class="fas fa-user-md"></i> Patient : {{ $patient->nom }} {{ $patient->prenom }}</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Date de Naissance</h6>
                                <p class="fw-bold">{{ $patient->date_de_naissance->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-venus-mars"></i> Sexe</h6>
                                <p class="fw-bold">{{ $patient->sexe }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-weight"></i> Poids</h6>
                                <p class="fw-bold">{{ $patient->weight }} kg</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-file-medical"></i> Numéro de Dossier Médical</h6>
                                <p class="fw-bold">{{ $patient->numero_dossier_medical }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-map-marker-alt"></i> Adresse</h6>
                                <p class="fw-bold">{{ $patient->adresse }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-phone"></i> Téléphone</h6>
                                <p class="fw-bold">{{ $patient->telephone }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-user-shield"></i> Contact Urgence</h6>
                                <p class="fw-bold">{{ $patient->nom_contact_urgence }} - {{ $patient->telephone_contact_urgence }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-allergies"></i> Allergies</h6>
                                <p class="fw-bold">{{ $patient->allergies ?: 'Aucune' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-notes-medical"></i> Antécédents Médicaux</h6>
                                <p class="fw-bold">{{ $patient->antecedents_medicaux ?: 'Aucun' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-procedures"></i> Antécédents Chirurgicaux</h6>
                                <p class="fw-bold">{{ $patient->antecedents_chirurgicaux ?: 'Aucun' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary">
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
