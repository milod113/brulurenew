@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">Modifier l'Évaluation Respiratoire</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.evaluation_respiratoire.update', $evaluation->evaluation_respiratoire_id) }}" method="POST" class="bg-light p-4 rounded shadow-sm">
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
            <label for="date_evaluation" class="form-label">Date d'Évaluation</label>
            <input type="date" name="date_evaluation" class="form-control" id="date_evaluation" value="{{ $evaluation->date_evaluation }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Signes de Brûlure des Voies Aériennes :</label>
            <select name="signes_brulure_voies_aeriennes" class="form-select custom-select" required>
                <option value="1" {{ $evaluation->signes_brulure_voies_aeriennes ? 'selected' : '' }}>Oui</option>
                <option value="0" {{ !$evaluation->signes_brulure_voies_aeriennes ? 'selected' : '' }}>Non</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="signe_suie" class="form-label">Signe de Suie dans les Narines ou la Bouche :</label>
            <select name="signe_suie" class="form-select custom-select" required>
                <option value="1" {{ $evaluation->signe_suie ? 'selected' : '' }}>Présence</option>
                <option value="0" {{ !$evaluation->signe_suie ? 'selected' : '' }}>Absence</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="enrouement" class="form-label">Enrouement ou Dysphonie :</label>
            <select name="enrouement" class="form-select custom-select" required>
                <option value="1" {{ $evaluation->enrouement ? 'selected' : '' }}>Présence</option>
                <option value="0" {{ !$evaluation->enrouement ? 'selected' : '' }}>Absence</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Dyspnée :</label>
            <select name="dyspnee" class="form-select custom-select" required>
                <option value="1" {{ $evaluation->dyspnee ? 'selected' : '' }}>Oui</option>
                <option value="0" {{ !$evaluation->dyspnee ? 'selected' : '' }}>Non</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Oxygénothérapie Nécessaire ?</label>
            <select name="oxygénotherapie" class="form-select custom-select" required>
                <option value="1" {{ $evaluation->oxygénotherapie ? 'selected' : '' }}>Oui</option>
                <option value="0" {{ !$evaluation->oxygénotherapie ? 'selected' : '' }}>Non</option>
            </select>
            <label for="oxygénotherapie_debit" class="form-label mt-2">Débit (si Oui)</label>
            <input type="text" name="oxygénotherapie_debit" class="form-control" id="oxygénotherapie_debit" value="{{ $evaluation->oxygénotherapie_debit }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Toux Productive de Suie ou Hémoptysie :</label>
            <select name="toux_productive" class="form-select custom-select" required>
                <option value="1" {{ $evaluation->toux_productive ? 'selected' : '' }}>Oui</option>
                <option value="0" {{ !$evaluation->toux_productive ? 'selected' : '' }}>Non</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="gaz_du_sang" class="form-label">Gaz du Sang (Résultats)</label>
            <textarea name="gaz_du_sang" class="form-control" id="gaz_du_sang" rows="3" required placeholder="pH, pCO2, pO2, HCO3">{{ $evaluation->gaz_du_sang }}</textarea>
        </div>

        <div class="mb-3">
            <label for="radiographie_thoracique" class="form-label">Radiographie Thoracique (Résultats)</label>
            <textarea name="radiographie_thoracique" class="form-control" id="radiographie_thoracique" rows="3" required>{{ $evaluation->radiographie_thoracique }}</textarea>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-primary me-md-2">Mettre à Jour l'Évaluation</button>
            <a href="{{ route('admin.evaluation_respiratoire.index') }}" class="btn btn-secondary">Annuler</a>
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
