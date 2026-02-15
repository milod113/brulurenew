@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center text-primary mb-4"><i class="fas fa-fire"></i> Détails de la Classification des Brûlures</h2>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-danger text-white text-center">
                    <h5><i class="fas fa-fire"></i> Classification des Brûlures</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">ID</h6>
                                <p class="fw-bold">{{ $burnClassification->id }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Hospitalisation ID</h6>
                                <p class="fw-bold">{{ $burnClassification->hospitalisation_id }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Surface Corporelle Brulée (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->surface_corporelle_brulee }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Tête (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->tete }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Cou (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->cou }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Torse Antérieur (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->torse_ant }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Torse Postérieur (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->torse_post }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Abdomen (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->abdomen }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Membre Supérieur (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->membre_sup }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Membre Inférieur (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->membre_inf }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Mains / Pieds (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->mains_pieds }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Périnée (%)</h6>
                                <p class="fw-bold">{{ $burnClassification->perinee }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Score Glasgow</h6>
                                <p class="fw-bold">{{ $burnClassification->score_glascow }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Brûlures des voies respiratoires</h6>
                                <p class="fw-bold">{{ $burnClassification->brulures_voies_respiratoires ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Créé le</h6>
                                <p class="fw-bold">{{ $burnClassification->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary">Mis à jour le</h6>
                                <p class="fw-bold">{{ $burnClassification->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.classification_burn.index') }}" class="btn btn-secondary">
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
        border-left: 5px solid #dc3545; /* Red color for burn classification */
        border-radius: 10px;
        margin-bottom: 1rem; /* Add margin between cards */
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
