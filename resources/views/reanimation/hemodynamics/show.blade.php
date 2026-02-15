@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center text-primary mb-4"><i class="fas fa-heartbeat"></i> Détails Hémodynamiques</h2>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-info text-white text-center">
                    <h5><i class="fas fa-notes-medical"></i> Informations Hémodynamiques Patient : {{ $hemodynamic->hospitalisation->patient->nom }} {{ $hemodynamic->hospitalisation->patient->prenom }}</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Patient -->

                        <!-- Date & Heure -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Date</h6>
                                <p class="fw-bold">{{ $hemodynamic->date }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-clock"></i> Heure</h6>
                                <p class="fw-bold">{{ $hemodynamic->time }}</p>
                            </div>
                        </div>
                        <!-- Fréquence Cardiaque -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-heart"></i> Fréquence Cardiaque (bpm)</h6>
                                <p class="fw-bold">{{ $hemodynamic->heart_rate }}</p>
                            </div>
                        </div>
                        <!-- Pression Artérielle -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-tint"></i> Pression Artérielle</h6>
                                <p class="fw-bold">{{ $hemodynamic->blood_pressure_systolic }}/{{ $hemodynamic->blood_pressure_diastolic }} mmHg</p>
                            </div>
                        </div>
                        <!-- Autres valeurs -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-flask"></i> Hématocrite (%)</h6>
                                <p class="fw-bold">{{ $hemodynamic->hematocrit }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-tint"></i> Hémoglobine (g/dL)</h6>
                                <p class="fw-bold">{{ $hemodynamic->hemoglobin }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-procedures"></i> Lactate (mmol/L)</h6>
                                <p class="fw-bold">{{ $hemodynamic->lactate }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-prescription-bottle-alt"></i> Débit Urinaire (mL/h)</h6>
                                <p class="fw-bold">{{ $hemodynamic->urine_output }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-tint"></i> Apport Liquidien (mL)</h6>
                                <p class="fw-bold">{{ $hemodynamic->fluid_intake }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-thermometer-half"></i> Température (°C)</h6>
                                <p class="fw-bold">{{ $hemodynamic->temperature }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-sticky-note"></i> Notes</h6>
                                <p class="fw-bold">{{ $hemodynamic->notes ?? 'Aucune note' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.hemodynamics.edit', $hemodynamic->id) }}" class="btn btn-warning me-md-2">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('admin.hemodynamics.index') }}" class="btn btn-secondary">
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
