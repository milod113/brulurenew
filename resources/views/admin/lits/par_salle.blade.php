@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <!-- Enhanced Title for Salle -->
    <h2 class="text-center mb-4" style="font-size: 2.5rem; font-weight: 700; color: #4CAF50; text-transform: uppercase; letter-spacing: 1px;">
        Salle N° {{ $numeroSalle }}
    </h2>

    <!-- Sub-Title for Beds -->
    <h3 class="text-center mb-5" style="font-size: 1.75rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8;">
        <!-- Remplis si tu veux -->
    </h3>

    <!-- Row to display the cards -->
    <div class="row">
        @foreach ($lits as $lit)
            <div class="col-md-4 mb-3">
                <div class="card shadow-lg border-0" style="background-color: {{ $lit->disponible ? '#d4edda' : '#f8d7da' }}; transition: transform 0.3s ease;">

                    <!-- Card Header with Lit Number -->
                    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: {{ $lit->disponible ? '#28a745' : '#dc3545' }}; color: white;">
                        <span class="font-weight-bold" style="font-size: 1.3rem;">Lit N° {{ $lit->numero }}</span>
                        <i class="fas {{ $lit->disponible ? 'fa-bed' : 'fa-user' }}"></i>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        @if ($lit->disponible)
                            <p class="text-success font-weight-bold" style="font-size: 1.1rem;">Disponible</p>
                        @else
                            @if ($lit->hospitalisation && $lit->hospitalisation->patient)
                            <p class="text-danger font-weight-bold" style="font-size: 1.1rem;">
                                <i class="fas fa-user-injured"></i> Occupé par :
                                {{ $lit->hospitalisation->patient->prenom }} {{ $lit->hospitalisation->patient->nom }}
                                ({{ \Carbon\Carbon::parse($lit->hospitalisation->patient->date_de_naissance)->age }} ans)
                            </p>

                                <ul class="mt-2 list-unstyled" style="font-size: 0.95rem;">
                                    <li><strong>Motif :</strong> {{ $lit->hospitalisation->motif_hospitalisation }}</li>
                                    <li><strong>Date d'admission :</strong> {{ \Carbon\Carbon::parse($lit->hospitalisation->date_admission)->format('d/m/Y') }}</li>
                                    <li><strong>Nombre de jours :</strong> {{ \Carbon\Carbon::parse($lit->hospitalisation->date_admission)->diffInDays(today()) }} jours</li>

                                </ul>
                                <!-- Dropdown Action Button -->
                                <div class="dropdown mt-2">
                                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-tasks"></i> Actions
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('admin.hospitalisations-history.createparam', ['hospitalisation_id' => $lit->hospitalisation->hospitalisation_id]) }}">
                                            <i class="fas fa-sign-out-alt"></i> Sortie Patient
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.bilans.demande_bilan', ['hospitalisation' => $lit->hospitalisation->hospitalisation_id]) }}">
                                            <i class="fas fa-vials"></i> Demander un bilan
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.demande-imagery.demande_imagerie', ['hospitalisation' => $lit->hospitalisation->hospitalisation_id]) }}">
                                            <i class="fas fa-x-ray"></i> Demander un scanner
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.observations.createobservation', ['hospitalisation_id' => $lit->hospitalisation->hospitalisation_id]) }}">
                                            <i class="fas fa-notes-medical"></i> Ajouter une Observation
                                        </a>
                                        <a class="dropdown-item" href="#"><i class="fas fa-file-medical"></i> Demander un acte</a>
                                        <a class="dropdown-item" href="#"><i class="fas fa-vials"></i> Demander un bilan</a>
                                        <a class="dropdown-item" href="#"><i class="fas fa-x-ray"></i> Demander une radiography</a>

                                    </div>
                                </div>

                            @else
                                <p class="text-danger font-weight-bold" style="font-size: 1.1rem;">
                                    <i class="fas fa-exclamation-triangle"></i> Occupé
                                </p>
                            @endif
                        @endif
                    </div>

                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Custom Styles for Enhanced Design -->
<style>
    .card {
        border-radius: 10px;
        overflow: visible !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        margin-bottom: 4cm; /* Vertical distance between cards */

        z-index: 1;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .card-header {
        font-weight: 600;
        font-size: 1.2rem;
        position: relative;
        z-index: 1;
    }

    .card-body p {
        font-size: 1.1rem;
        margin-bottom: 0;
    }

    .fas {
        margin-left: 8px;
    }

    .text-success, .text-danger {
        font-size: 1.1rem;
        font-weight: 600;
    }

    h2, h3 {
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 1s ease-out;
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .col-md-4 {
            max-width: 100%;
            flex: 0 0 100%;
        }
    }

    /* Ensure dropdown menu appears above everything */
    .dropdown-menu {
        position: absolute !important;
        z-index: 1050 !important;
    }

    /* Allow cards to show dropdowns fully */
    .row, .container {
        overflow: visible !important;
    }
</style>

<!-- jQuery (Full version) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- Bootstrap 4.6 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Initialize dropdown (optional, if needed) -->
<script>
    $(document).ready(function() {
        // Explicitly initialize dropdown toggle
        $('.dropdown-toggle').dropdown();
    });
</script>

@endsection
