@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4"><i class="fas fa-lungs"></i> Détails de l'Évaluation Respiratoire</h2>

    <div class="bg-white p-4 rounded shadow-sm">
        <!-- Patient Information in Card Header -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user"></i> Patient:
                    {{ $evaluation->hospitalisation->patient->nom }} {{ $evaluation->hospitalisation->patient->prenom }}
                </h5>
            </div>
        </div>

        <!-- Evaluation Details in Cards -->
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Date d'Évaluation</h6>
                    <p class="fw-bold">{{ \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y') }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-exclamation-triangle"></i> Signes de Brûlure des Voies Aériennes</h6>
                    <p class="fw-bold">{{ $evaluation->signes_brulure_voies_aeriennes ? 'Oui' : 'Non' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-smoking"></i> Signe de Suie</h6>
                    <p class="fw-bold">{{ $evaluation->signe_suie ? 'Oui' : 'Non' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-microphone-alt"></i> Enrouement</h6>
                    <p class="fw-bold">{{ $evaluation->enrouement ? 'Oui' : 'Non' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-lungs"></i> Dyspnée</h6>
                    <p class="fw-bold">{{ $evaluation->dyspnee ? 'Oui' : 'Non' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-medkit"></i> Oxygénothérapie Nécessaire</h6>
                    <p class="fw-bold">{{ $evaluation->oxygénotherapie ? 'Oui' : 'Non' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-wind"></i> Toux Productive</h6>
                    <p class="fw-bold">{{ $evaluation->toux_productive ? 'Oui' : 'Non' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-lungs"></i> Débit Oxygénothérapie</h6>
                    <p class="fw-bold">{{ $evaluation->oxygénotherapie_debit ?: 'N/A' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-vial"></i> Gaz du Sang</h6>
                    <p class="fw-bold">{{ $evaluation->gaz_du_sang }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-x-ray"></i> Radiographie Thoracique</h6>
                    <p class="fw-bold">{{ $evaluation->radiographie_thoracique }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
            <a href="{{ route('admin.evaluation_respiratoire.edit', $evaluation->evaluation_respiratoire_id) }}" class="btn btn-warning me-md-2">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <a href="{{ route('admin.evaluation_respiratoire.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la Liste
            </a>
        </div>
    </div>
</div>

<style>
    /* Custom Styles */
    body {
        background-color: #f8f9fa;
    }

    .container {
        max-width: 900px;
    }

    .bg-white {
        background-color: #fff;
    }

    .shadow-sm {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .card {
        border-radius: 12px;
        border-left: 5px solid #17a2b8;
    }

    .card-header {
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        font-weight: bold;
    }

    .text-secondary {
        color: #6c757d !important;
    }

    .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }

    .btn-warning:hover {
        background-color: #e0a800;
        border-color: #d39e00;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #545b62;
    }

    .btn i {
        margin-right: 0.5rem;
    }
</style>

@endsection
