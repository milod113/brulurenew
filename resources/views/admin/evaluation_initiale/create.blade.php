@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4"><i class="fas fa-plus-circle"></i> Ajouter une Nouvelle Évaluation Initiale</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.evaluation_initiale.store') }}" method="POST" class="bg-light p-4 rounded shadow-sm">
        @csrf

        <!-- Hospitalisation Selection -->
        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label"><i class="fas fa-hospital"></i> Sélectionner l'Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select" id="hospitalisation_id" required onchange="setHospitalisationColor(this)">
                <option value="">Sélectionner l'Hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}">{{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="date_evaluation" class="form-label"><i class="fas fa-calendar-alt"></i> Date d'Évaluation</label>
            <input type="date" name="date_evaluation" class="form-control" id="date_evaluation" required oninput="setInputColor(this)">
        </div>

        <!-- Evaluation Card -->
        <div class="card mb-4">
            <div class="card-body">

                <div class="mb-3">
                    <label for="etat_general" class="form-label"><i class="fas fa-heartbeat"></i> État Général</label>
                    <select name="etat_general" class="form-select" id="etat_general" required onchange="setEtatGeneralColor(this)">
                        <option value="">Sélectionner...</option>
                        <option value="Bon">Bon</option>
                        <option value="Mauvais">Mauvais</option>
                        <option value="Grave">Grave</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="etat_psychologique" class="form-label"><i class="fas fa-brain"></i> État Psychologique</label>
                    <select name="etat_psychologique" class="form-select" id="etat_psychologique" required onchange="setEtatPsychologiqueColor(this)">
                        <option value="">Sélectionner l'État Psychologique</option>
                        <option value="Stable">Stable</option>
                        <option value="Anxieux">Anxieux</option>
                        <option value="Dépressif">Dépressif</option>
                        <option value="Confus">Confus</option>
                        <option value="Agité">Agité</option>
                        <option value="Calme">Calme</option>
                        <option value="Irritable">Irritable</option>
                        <option value="Apathique">Apathique</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tension_arterielle" class="form-label"><i class="fas fa-tachometer-alt"></i> Tension Artérielle</label>
                    <input type="text" name="tension_arterielle" class="form-control" id="tension_arterielle" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="frequence_cardiaque" class="form-label"><i class="fas fa-heart"></i> Fréquence Cardiaque</label>
                    <input type="number" name="frequence_cardiaque" class="form-control" id="frequence_cardiaque" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="frequence_respiratoire" class="form-label"><i class="fas fa-lungs"></i> Fréquence Respiratoire</label>
                    <input type="number" name="frequence_respiratoire" class="form-control" id="frequence_respiratoire" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="temperature_corporelle" class="form-label"><i class="fas fa-thermometer-half"></i> Température Corporelle</label>
                    <input type="number" step="0.01" name="temperature_corporelle" class="form-control" id="temperature_corporelle" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="saturation_o2" class="form-label"><i class="fas fa-tint"></i> Saturation en Oxygène</label>
                    <input type="number" step="0.01" name="saturation_o2" class="form-control" id="saturation_o2" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="douleur_eva" class="form-label"><i class="fas fa-exclamation-triangle"></i> Douleur (0-10)</label>
                    <input type="number" name="douleur_eva" class="form-control" id="douleur_eva" min="0" max="10" required oninput="setInputColor(this)">
                </div>

            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-success me-md-2"><i class="fas fa-check"></i> Créer l'Évaluation</button>
            <a href="{{ route('admin.evaluation_initiale.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Annuler</a>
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

    function setEtatGeneralColor(selectElement) {
        switch (selectElement.value) {
            case "Bon":
                selectElement.style.backgroundColor = 'green';
                selectElement.style.color = 'white';
                break;
            case "Mauvais":
                selectElement.style.backgroundColor = 'orange';
                selectElement.style.color = 'white';
                break;
            case "Grave":
                selectElement.style.backgroundColor = 'red';
                selectElement.style.color = 'white';
                break;
            default:
                selectElement.style.backgroundColor = '';
                selectElement.style.color = '';
        }
    }

    function setEtatPsychologiqueColor(selectElement) {
        if (selectElement.value === "Stable") {
            selectElement.style.backgroundColor = 'green';
            selectElement.style.color = 'white';
        } else {
            selectElement.style.backgroundColor = 'red';
            selectElement.style.color = 'white';
        }
    }

    function setInputColor(inputElement) {
        if (inputElement.value) {
            inputElement.style.backgroundColor = '#add8e6'; // Light blue for filled inputs
        } else {
            inputElement.style.backgroundColor = ''; // Reset background color if empty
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
