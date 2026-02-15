@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4"><i class="fas fa-calculator"></i> Créatinine Cockcroft gault and MDRD</h2>

    <div class="bg-white p-4 rounded shadow-sm">
        <!-- Patient Information in Card Header -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user"></i> Patient:
                    {{ $creatinine->hospitalisation->patient->nom }} {{ $creatinine->hospitalisation->patient->prenom }}
                </h5>
            </div>
        </div>

        <!-- Patient Details -->
        <div class="row g-3 mb-4">
            @php
                use Carbon\Carbon;

                $patient = $creatinine->hospitalisation->patient;
                $dateNaissance = $patient->date_de_naissance;
                $age = Carbon::parse($dateNaissance)->age; // Calculate age
            @endphp
            <div class="col-md-6">
                <div class="card small-card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Âge</h6>
                    <p class="fw-bold">{{ $age }} ans</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card small-card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-venus-mars"></i> Sexe</h6>
                    <p class="fw-bold">{{ ucfirst($patient->sexe) }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card small-card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-weight"></i> Pondération</h6>
                    <p class="fw-bold">{{ $patient->weight }} kg</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card small-card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-kidney"></i> Creatinine Value</h6>
                    <p class="fw-bold">{{ $creatinine->creatinine_value }}</p>
                </div>
            </div>
        </div>

        <!-- Calculation Results -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card small-card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-prescription"></i> Résultat Cockcroft-Gault</h6>
                    <p class="fw-bold">{{ $creatinine->cockcroft_gault }} mL/min</p>
                    <p class="mb-1"><strong>Interprétation :</strong> <span class="text-success">{{ $creatinine->cockcroft_interpretation }}</span></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card small-card p-3 shadow-sm">
                    <h6 class="text-secondary"><i class="fas fa-prescription"></i> Résultat MDRD</h6>
                    <p class="fw-bold">{{ $creatinine->mdrd }} mL/min</p>
                    <p class="mb-1"><strong>Interprétation :</strong> <span class="text-success">{{ $creatinine->mdrd_interpretation }}</span></p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
            <a href="{{ route('admin.creatinine.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
            <a href="{{ route('admin.creatinine.index', $creatinine->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Modifier</a>
        </div>
    </div>
</div>

<!-- Include FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    body {
        background-color: #f8f9fa;
    }

    .bg-white {
        background-color: #fff;
    }

    .shadow-sm {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .card {
        border-radius: 12px;
    }

    .card-header {
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        font-weight: bold;
    }

    .small-card {
        border-left: 5px solid #17a2b8; /* Border color */
        border-radius: 10px; /* Rounded corners */
    }

    .text-secondary {
        font-weight: bold;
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
