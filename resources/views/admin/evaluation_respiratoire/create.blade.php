@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">Ajouter une Nouvelle Évaluation Respiratoire</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.evaluation_respiratoire.store') }}" method="POST" class="bg-light p-4 rounded shadow-sm">
        @csrf

        <!-- Hospitalisation Selection -->
        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Sélectionner l'Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select" id="hospitalisation_id" required onchange="setHospitalisationColor(this)">
                <option value="">Sélectionner l'Hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}">{{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="date_evaluation" class="form-label">Date d'Évaluation</label>
            <input type="date" name="date_evaluation" class="form-control" id="date_evaluation" required>
        </div>

        <!-- Evaluation Card -->
        <div class="card mb-4">
            <div class="card-body">
                <h3 class="card-title"><i class="fas fa-stethoscope"></i> Évaluation Respiratoire</h3>

                <div class="mb-3">
                    <label class="form-label">Signes de Brûlure des Voies Aériennes :</label>
                    <select name="signes_brulure_voies_aeriennes" class="form-select" required onchange="toggleColor(this)">
                        <option value="">Sélectionner</option>
                        <option value="Oui">Oui</option>
                        <option value="Non">Non</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="signe_suie" class="form-label">Signe de Suie dans les Narines ou la Bouche :</label>
                    <select name="signe_suie" class="form-select" required onchange="toggleColor(this)">
                        <option value="">Sélectionner</option>
                        <option value="Présence">Présence</option>
                        <option value="Absence">Absence</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="enrouement" class="form-label">Enrouement ou Dysphonie :</label>
                    <select name="enrouement" class="form-select" required onchange="toggleColor(this)">
                        <option value="">Sélectionner</option>
                        <option value="Présence">Présence</option>
                        <option value="Absence">Absence</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dyspnée :</label>
                    <select name="dyspnee" class="form-select" required onchange="toggleColor(this)">
                        <option value="">Sélectionner</option>
                        <option value="Oui">Oui</option>
                        <option value="Non">Non</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Oxygénothérapie Nécessaire ?</label>
                    <select name="oxygénotherapie" class="form-select" required onchange="toggleColor(this)">
                        <option value="">Sélectionner</option>
                        <option value="Oui">Oui</option>
                        <option value="Non">Non</option>
                    </select>
                    <label for="oxygénotherapie_debit" class="form-label mt-2">Débit (si Oui)</label>
                    <input type="text" name="oxygénotherapie_debit" class="form-control" id="oxygénotherapie_debit">
                </div>

                <div class="mb-3">
                    <label class="form-label">Toux Productive de Suie ou Hémoptysie :</label>
                    <select name="toux_productive" class="form-select" required onchange="toggleColor(this)">
                        <option value="">Sélectionner</option>
                        <option value="Oui">Oui</option>
                        <option value="Non">Non</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="gaz_du_sang" class="form-label">Gaz du Sang (Résultats)</label>
                    <textarea name="gaz_du_sang" class="form-control" id="gaz_du_sang" rows="3" required placeholder="pH, pCO2, pO2, HCO3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="radiographie_thoracique" class="form-label">Radiographie Thoracique (Résultats)</label>
                    <textarea name="radiographie_thoracique" class="form-control" id="radiographie_thoracique" rows="3" required></textarea>
                </div>

            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-success me-md-2">Créer l'Évaluation</button>
            <a href="{{ route('admin.evaluation_respiratoire.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script>
    function setHospitalisationColor(selectElement) {
        if (selectElement.value) {
            selectElement.style.backgroundColor = 'orange'; // Set to orange if a hospitalisation is selected
            selectElement.style.color = 'white'; // Change text color for visibility
        } else {
            selectElement.style.backgroundColor = ''; // Reset background color if no selection
            selectElement.style.color = ''; // Reset text color
        }
    }

    function toggleColor(selectElement) {
        if (selectElement.value === "Oui" || selectElement.value === "Présence") {
            selectElement.style.backgroundColor = 'red';
            selectElement.style.color = 'white'; // Change text color for visibility
        } else if (selectElement.value === "Non" || selectElement.value === "Absence") {
            selectElement.style.backgroundColor = 'green';
            selectElement.style.color = 'white'; // Change text color for visibility
        } else {
            selectElement.style.backgroundColor = ''; // Reset background color
            selectElement.style.color = ''; // Reset text color
        }
    }
</script>

<style>
    .container {
        max-width: 800px;
    }

    .card {
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .form-control, .form-select {
        border-radius: 0.5rem;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #545b62;
    }
</style>
@endsection
