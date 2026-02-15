@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header with back button -->
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('admin.observations.index') }}" class="btn btn-outline-secondary rounded-circle me-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="mb-0 text-primary">
                    <i class="fas fa-file-medical-alt me-2"></i>Nouvelle Observation Médicale
                </h2>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>
                        Enregistrer une Nouvelle Observation
                    </h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.observations.store') }}" method="POST" id="observationForm">
                        @csrf

                        <!-- Patient Selection -->
                        <div class="mb-4">
                            <label for="hospitalisation_id" class="form-label fw-bold">
                                <i class="fas fa-procedures me-2"></i>Patient Hospitalisé
                            </label>
                            <select name="hospitalisation_id" id="hospitalisation_id" class="form-select form-select-lg" required>
                                <option value="" disabled selected>Sélectionnez un patient hospitalisé</option>
                                @foreach($hospitalisations as $hospitalisation)
                                    <option value="{{ $hospitalisation->hospitalisation_id }}">
                                        {{ $hospitalisation->patient->prenom }} {{ $hospitalisation->patient->nom }}
                                        (ID: {{ $hospitalisation->hospitalisation_id }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Sélectionnez le patient concerné par cette observation</small>
                        </div>

                        <!-- Doctor Selection -->
                        <div class="mb-4">
                            <label for="user_id" class="form-label fw-bold">
                                <i class="fas fa-user-md me-2"></i>Médecin Responsable
                            </label>
                            <select name="user_id" id="user_id" class="form-select form-select-lg" required>
                                <option value="" disabled selected>Sélectionnez le médecin</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Observation Title -->
                        <div class="mb-4">
                            <label for="titre_observation" class="form-label fw-bold">
                                <i class="fas fa-heading me-2"></i>Titre de l'Observation
                            </label>
                            <input type="text" name="titre_observation" id="titre_observation"
                                   class="form-control form-control-lg"
                                   placeholder="Ex: Évolution de l'état post-opératoire" required>
                        </div>

                        <!-- Observation Details -->
                        <div class="mb-4">
                            <label for="observation" class="form-label fw-bold">
                                <i class="fas fa-file-medical me-2"></i>Détails de l'Observation
                            </label>
                            <textarea name="observation" id="observation" class="form-control"
                                      rows="6" placeholder="Décrire en détail les observations cliniques..." required></textarea>
                            <div class="form-text">Soyez aussi précis que possible dans vos observations.</div>
                        </div>

                        <!-- Date and Time -->
                        <div class="mb-4">
                            <label for="datetime" class="form-label fw-bold">
                                <i class="far fa-calendar-alt me-2"></i>Date et Heure
                            </label>
                            <input type="datetime-local" name="datetime" id="datetime"
                                   class="form-control form-control-lg" required>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between mt-5">
                            <button type="reset" class="btn btn-outline-danger px-4 py-2">
                                <i class="fas fa-eraser me-2"></i> Effacer
                            </button>
                            <button type="submit" class="btn btn-primary px-4 py-2">
                                <i class="fas fa-save me-2"></i> Enregistrer l'Observation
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
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
    }

    .form-select-lg, .form-control-lg {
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

    .btn-outline-danger {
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
        .card-header h4 {
            font-size: 1.2rem;
        }

        .form-select-lg, .form-control-lg {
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
            // You can add additional validation here if needed
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
</script>
@endsection
