@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Card with shadow and rounded corners -->
            <div class="card shadow-lg border-0 rounded-lg">
                <!-- Card header with gradient background -->
                <div class="card-header bg-gradient-primary text-dark py-3" style="color: #001f3f;">
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="{{ url()->previous() }}" class="btn btn-light btn-sm rounded-circle">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h3 class="mb-0 text-center flex-grow-1">
                            <i class="fas fa-file-medical-alt me-2"></i>
                            Nouvelle Observation Médicale
                        </h3>
                    </div>
                    <h5 class="text-center mt-2 mb-0">
                        <span class="text-danger">
                            Patient: {{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}
                        </span>
                    </h5>
                </div>

                <!-- Card body -->
                <div class="card-body p-4">
                    <form action="{{ route('admin.observations.store') }}" method="POST" id="observationForm">
                        @csrf

                        <!-- Hidden fields -->
                        <input type="hidden" name="hospitalisation_id" value="{{ $hospitalisation->hospitalisation_id }}">
                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

                        <!-- Observation Title -->
                        <div class="mb-4">
                            <label for="titre_observation" class="form-label fw-bold text-primary">
                                <i class="fas fa-heading me-2"></i>Titre de l'Observation
                            </label>
                            <input type="text" name="titre_observation" id="titre_observation"
                                   class="form-control form-control-lg"
                                   placeholder="Ex: État post-opératoire, Suivi quotidien..." required>
                            <div class="form-text">Donnez un titre clair et concis</div>
                        </div>

                        <!-- Observation Details -->
                        <div class="mb-4">
                            <label for="observation" class="form-label fw-bold text-primary">
                                <i class="fas fa-notes-medical me-2"></i>Détails de l'Observation
                            </label>
                            <textarea name="observation" id="observation" class="form-control"
                                      rows="6" placeholder="Décrivez en détail vos observations cliniques..." required></textarea>
                            <div class="form-text">Soyez précis et complet dans vos observations</div>
                        </div>

                        <!-- Date and Time -->
                        <div class="mb-4">
                            <label for="datetime" class="form-label fw-bold text-primary">
                                <i class="far fa-calendar-alt me-2"></i>Date et Heure
                            </label>
                            <input type="datetime-local" name="datetime" id="datetime"
                                   class="form-control" required>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                            <button type="reset" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-eraser me-2"></i> Effacer
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    body {
        background-color: #f8fafc;
    }

    .card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
    }

    .form-control-lg {
        padding: 0.75rem 1rem;
        font-size: 1.05rem;
    }

    textarea.form-control {
        min-height: 200px;
        resize: vertical;
    }

    .btn-outline-secondary {
        border-width: 2px;
    }

    .btn-primary {
        background-color: #3a7bd5;
        border-color: #3a7bd5;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #2c5fb3;
        border-color: #2c5fb3;
        transform: translateY(-2px);
    }

    .form-label {
        color: #495057;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-header h3 {
            font-size: 1.3rem;
        }

        .form-control-lg {
            font-size: 1rem;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set default datetime to now
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        document.getElementById('datetime').value = now.toISOString().slice(0, 16);

        // Form validation
        const form = document.getElementById('observationForm');
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
</script>
@endsection
