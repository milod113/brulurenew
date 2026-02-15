@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center text-primary mb-4"><i class="fas fa-file-medical"></i> Fiche d'Hospitalisation</h2>

    <div class="row align-items-stretch">
        <!-- Patient Information -->
        <div class="col-md-6">
            <div class="card shadow-lg h-100">
                <div class="card-header bg-primary text-white text-center">
                    <h5><i class="fas fa-user-injured"></i> Informations du Patient</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-user"></i> Nom Prénom</h6>
                                <p class="fw-bold">{{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Date de Naissance</h6>
                                <p class="fw-bold">{{ $hospitalisation->patient->date_de_naissance->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-venus-mars"></i> Sexe</h6>
                                <p class="fw-bold">{{ $hospitalisation->patient->sexe }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-file-medical"></i> Dossier Médical</h6>
                                <p class="fw-bold">{{ $hospitalisation->patient->numero_dossier_medical }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-allergies"></i> Allergies</h6>
                                <p class="fw-bold">{{ $hospitalisation->patient->allergies ?: 'Aucune' }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-notes-medical"></i> Antécédents Médicaux</h6>
                                <p class="fw-bold">{{ $hospitalisation->patient->antecedents_medicaux ?: 'Aucun' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hospitalisation Details -->
        <div class="col-md-6">
            <div class="card shadow-lg h-100">
                <div class="card-header bg-success text-white text-center">
                    <h5><i class="fas fa-procedures"></i> Détails de l'Hospitalisation</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-check"></i> Date Admission</h6>
                                <p class="fw-bold">{{ $hospitalisation->date_admission->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-stethoscope"></i> Motif Hospitalisation</h6>
                                <p class="fw-bold">{{ $hospitalisation->motif_hospitalisation }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-hospital"></i> Service</h6>
                                <p class="fw-bold">{{ $hospitalisation->service_hospitalisation }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-bed"></i> Chambre</h6>
                                <p class="fw-bold">{{ $hospitalisation->chambre }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-user-md"></i> Médecin Traitant</h6>
                                <p class="fw-bold">{{ $hospitalisation->medecin_traitant }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Other Sections -->
    <div class="row align-items-stretch mt-3">
        <div class="col-md-6">
            <div class="card shadow-lg h-100">
                <div class="card-header bg-danger text-white text-center">
                    <h5><i class="fas fa-fire"></i> Circonstances de la Brûlure</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Date de l'Accident</h6>
                                <p class="fw-bold">{{ $brulure->date_accident->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-exclamation-triangle"></i> Cause</h6>
                                <p class="fw-bold">{{ ucfirst($brulure->cause_brulure) }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-user-shield"></i> Agent Responsable</h6>
                                <p class="fw-bold">{{ ucfirst($brulure->agent_responsable) }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-first-aid"></i> Premiers Soins</h6>
                                <p class="fw-bold">{{ $brulure->premiers_soins }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-thermometer-half"></i> Refroidissement Appliqué</h6>
                                <p class="fw-bold">{{ $brulure->refroidissement ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-lg h-100">
                <div class="card-header bg-warning text-dark text-center">
                    <h5><i class="fas fa-brain"></i> Score de Glasgow</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-check"></i> Date d'Évaluation</h6>
                                <p class="fw-bold">{{ \Carbon\Carbon::parse($evaluation->created_at)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-eye"></i> Ouverture des Yeux</h6>
                                <p class="fw-bold">{{ $evaluation->ouverture_des_yeux }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-comments"></i> Réponse Verbale</h6>
                                <p class="fw-bold">{{ $evaluation->reponse_verbale }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-hand-paper"></i> Réponse Motrice</h6>
                                <p class="fw-bold">{{ $evaluation->reponse_motrice }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-tachometer-alt"></i> Score Total</h6>
                                <p class="fw-bold"><span class="badge bg-primary">{{ $evaluation->score_total }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Evaluation Initiale Section -->
    <div class="row align-items-stretch mt-3">
        <div class="col-md-12">
            <div class="card shadow-lg h-100">
                <div class="card-header bg-info text-white text-center">
                    <h5><i class="fas fa-stethoscope"></i> Évaluation Initiale</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Date d'Évaluation -->
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-calendar-alt"></i> Date d'Évaluation</h6>
                                <p class="fw-bold">{{ \Carbon\Carbon::parse($evaluationi->date_evaluation)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <!-- État Général -->
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-user-md"></i> État Général</h6>
                                <p class="fw-bold">{{ $evaluationi->etat_general }}</p>
                            </div>
                        </div>
                        <!-- Tension Artérielle -->
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-heartbeat"></i> Tension Artérielle</h6>
                                <p class="fw-bold">{{ $evaluationi->tension_arterielle }}</p>
                            </div>
                        </div>
                        <!-- Fréquence Cardiaque -->
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-heart"></i> Fréquence Cardiaque</h6>
                                <p class="fw-bold">{{ $evaluationi->frequence_cardiaque }}</p>
                            </div>
                        </div>
                        <!-- Fréquence Respiratoire -->
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-lungs"></i> Fréquence Respiratoire</h6>
                                <p class="fw-bold">{{ $evaluationi->frequence_respiratoire }}</p>
                            </div>
                        </div>
                        <!-- Température Corporelle -->
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-thermometer-half"></i> Température Corporelle</h6>
                                <p class="fw-bold">{{ $evaluationi->temperature_corporelle }} °C</p>
                            </div>
                        </div>
                        <!-- Saturation en Oxygène -->
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-tint"></i> Saturation en Oxygène</h6>
                                <p class="fw-bold">{{ $evaluationi->saturation_o2 }}%</p>
                            </div>
                        </div>
                        <!-- Douleur -->
                        <div class="col-md-6">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-exclamation-triangle"></i> Douleur (0-10)</h6>
                                <p class="fw-bold">{{ $evaluationi->douleur_eva }}</p>
                            </div>
                        </div>
                        <!-- État Psychologique -->
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-brain"></i> État Psychologique</h6>
                                <p class="fw-bold">{{ $evaluationi->etat_psychologique }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Evaluation Respiratoire Section -->
    <div class="row align-items-stretch mt-3">
        <div class="col-md-12">
            <div class="card shadow-lg h-100">
                <div class="card-header bg-info text-white text-center">
                    <h5><i class="fas fa-lungs"></i> Évaluation Respiratoire</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-smog"></i> Signe de Suie</h6>
                                <p class="fw-bold">{{ $evaluationr->signe_suie ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-lungs"></i> Dyspnée</h6>
                                <p class="fw-bold">{{ $evaluationr->dyspnee ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="small-card p-3 shadow-sm">
                                <h6 class="text-secondary"><i class="fas fa-oxygen-mask"></i> Oxygénothérapie</h6>
                                <p class="fw-bold">{{ $evaluationr->oxygénotherapie ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                    </div>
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

<!-- FontAwesome Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<style>
    .small-card {
        border-left: 5px solid #007bff; /* Default border color */
        border-radius: 10px;
    }

    .small-card h6 {
        margin-bottom: 0.5rem;
    }
</style>

@endsection
