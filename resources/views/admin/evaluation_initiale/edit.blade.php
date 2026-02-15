@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">Modifier l'Évaluation Initiale</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.evaluation_initiale.update', $evaluation->evaluation_id) }}" method="POST" class="bg-light p-4 rounded shadow-sm">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Sélectionner l'Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select custom-select" id="hospitalisation_id" required>
                <option value="">Sélectionner l'Hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}" {{ $evaluation->hospitalisation_id == $hospitalisation->hospitalisation_id ? 'selected' : '' }}>
                        {{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="date_evaluation" class="form-label">Date d'Evaluation</label>
            <input type="date" name="date_evaluation" class="form-control" id="date_evaluation" value="{{ $evaluation->date_evaluation }}" required>
        </div>

        <div class="mb-3">
            <label for="etat_general" class="form-label">État Général</label>
            <select name="etat_general" class="form-select custom-select" id="etat_general" required>
                <option value="">Sélectionner...</option>
                <option value="Bon" {{ $evaluation->etat_general == 'Bon' ? 'selected' : '' }}>Bon</option>
                <option value="Mauvais" {{ $evaluation->etat_general == 'Mauvais' ? 'selected' : '' }}>Mauvais</option>
                <option value="Grave" {{ $evaluation->etat_general == 'Grave' ? 'selected' : '' }}>Grave</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="tension_arterielle" class="form-label">Tension Artérielle</label>
            <input type="text" name="tension_arterielle" class="form-control" id="tension_arterielle" value="{{ $evaluation->tension_arterielle }}" required>
        </div>

        <div class="mb-3">
            <label for="frequence_cardiaque" class="form-label">Fréquence Cardiaque</label>
            <input type="number" name="frequence_cardiaque" class="form-control" id="frequence_cardiaque" value="{{ $evaluation->frequence_cardiaque }}" required>
        </div>

        <div class="mb-3">
            <label for="frequence_respiratoire" class="form-label">Fréquence Respiratoire</label>
            <input type="number" name="frequence_respiratoire" class="form-control" id="frequence_respiratoire" value="{{ $evaluation->frequence_respiratoire }}" required>
        </div>

        <div class="mb-3">
            <label for="temperature_corporelle" class="form-label">Température Corporelle</label>
            <input type="number" step="0.01" name="temperature_corporelle" class="form-control" id="temperature_corporelle" value="{{ $evaluation->temperature_corporelle }}" required>
        </div>

        <div class="mb-3">
            <label for="saturation_o2" class="form-label">Saturation en Oxygène</label>
            <input type="number" step="0.01" name="saturation_o2" class="form-control" id="saturation_o2" value="{{ $evaluation->saturation_o2 }}" required>
        </div>

        <div class="mb-3">
            <label for="douleur_eva" class="form-label">Douleur (0-10)</label>
            <input type="number" name="douleur_eva" class="form-control" id="douleur_eva" min="0" max="10" value="{{ $evaluation->douleur_eva }}" required>
        </div>

        <div class="mb-3">
            <label for="etat_psychologique" class="form-label">État Psychologique</label>
            <input type="text" name="etat_psychologique" class="form-control" id="etat_psychologique" value="{{ $evaluation->etat_psychologique }}" required>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-primary me-md-2">Mettre à Jour l'Évaluation</button>
            <a href="{{ route('admin.evaluation_initiale.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<style>
    /* Styling personnalisé des sélecteurs */
    .custom-select {
        appearance: none; /* Retirer la flèche par défaut */
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        padding: 0.375rem 1.75rem 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        color: #495057;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .custom-select:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .custom-select:hover {
        border-color: #80bdff;
    }

    /* Styling général du formulaire */
    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 5px rgba(128, 189, 255, 0.5);
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004085;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #545b62;
    }

    .bg-light {
        background-color: #f8f9fa !important;
    }

    .shadow-sm {
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075) !important;
    }

    .rounded {
        border-radius: 0.25rem !important;
    }

    .text-center {
        text-align: center !important;
    }

    .mb-4 {
        margin-bottom: 1.5rem !important;
    }

    .d-grid {
        display: grid !important;
    }

    .gap-2 {
        gap: 0.5rem !important;
    }

    .d-md-flex {
        display: flex !important;
    }

    .justify-content-md-end {
        justify-content: flex-end !important;
    }

    .me-md-2 {
        margin-right: 0.5rem !important;
    }
</style>
@endsection
