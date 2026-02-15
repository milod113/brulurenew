@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center text-primary mb-4"><i class="fas fa-brain"></i> Détails du Score de Glasgow</h2>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-info text-white text-center">
                    <h5><i class="fas fa-user-md"></i> Le patient : {{ $evaluation->hospitalisation->patient->nom }} {{$evaluation->hospitalisation->patient->prenom }}</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        <!-- Ouverture des Yeux -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-eye"></i> Ouverture des Yeux</h6>
                                <p class="fw-bold">{{ $evaluation->ouverture_des_yeux }} ({{ $evaluation->ouverture_des_yeuxs }})</p>
                            </div>
                        </div>
                        <!-- Réponse Verbale -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-comment-alt"></i> Réponse Verbale</h6>
                                <p class="fw-bold">{{ $evaluation->reponse_verbale }} ({{ $evaluation->reponse_verbales }})</p>
                            </div>
                        </div>
                        <!-- Réponse Motrice -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-hand-paper"></i> Réponse Motrice</h6>
                                <p class="fw-bold">{{ $evaluation->reponse_motrice }} ({{ $evaluation->reponse_motrices }})</p>
                            </div>
                        </div>
                        <!-- Score Total -->
                        <div class="col-md-6">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calculator"></i> Score Total</h6>
                                <p class="fw-bold">{{ $evaluation->score_total }}</p>
                            </div>
                        </div>
                        <!-- Date d'Évaluation -->
                        <div class="col-md-12">
                            <div class="card small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Date d'Évaluation</h6>
                                <p class="fw-bold">{{ \Carbon\Carbon::parse($evaluation->created_at)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.glasgow_score.index') }}" class="btn btn-secondary">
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
