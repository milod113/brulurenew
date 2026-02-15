@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4"><i class="fas fa-plus-circle"></i> Add New Brûlure</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.brulures.store') }}" method="POST" class="bg-light p-4 rounded">
                @csrf

                <div class="mb-3">
                    <label for="hospitalisation_id" class="form-label"><i class="fas fa-hospital"></i> Select Hospitalisation</label>
                    <select name="hospitalisation_id" class="form-select custom-select" id="hospitalisation_id" required onchange="setSelectColor(this)">
                        <option value="">Select Hospitalisation</option>
                        @foreach($hospitalisations as $hospitalisation)
                            <option value="{{ $hospitalisation->hospitalisation_id }}">{{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="date_accident" class="form-label"><i class="fas fa-calendar-alt"></i> Date of Accident</label>
                    <input type="date" name="date_accident" class="form-control" id="date_accident" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="lieu_accident" class="form-label"><i class="fas fa-map-marker-alt"></i> Location of Accident</label>
                    <select name="lieu_accident" class="form-select custom-select" id="lieu_accident" required onchange="setSelectColor(this)">
                        <option value="domicile">Domicile</option>
                        <option value="travail">Travail</option>
                        <option value="exterieur">Extérieur</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="cause_brulure" class="form-label"><i class="fas fa-fire"></i> Cause of Burn</label>
                    <select name="cause_brulure" class="form-select custom-select" id="cause_brulure" required onchange="setSelectColor(this)">
                        <option value="thermique">Thermique</option>
                        <option value="chimique">Chimique</option>
                        <option value="electrique">Électrique</option>
                        <option value="radiation">Radiation</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="agent_responsable" class="form-label"><i class="fas fa-user-shield"></i> Responsible Agent</label>
                    <select name="agent_responsable" class="form-select custom-select" id="agent_responsable" onchange="setSelectColor(this)">
                        <option value="feu">Feu</option>
                        <option value="liquide_chaud">Liquide Chaud</option>
                        <option value="produit_chimique">Produit Chimique</option>
                        <option value="substance_corrosive">Substance Corrosive</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="duree_exposition" class="form-label"><i class="fas fa-clock"></i> Duration of Exposure (in minutes)</label>
                    <input type="number" name="duree_exposition" class="form-control" id="duree_exposition" oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="perte_connaissance" class="form-label"><i class="fas fa-exclamation-circle"></i> Loss of Consciousness</label>
                    <select name="perte_connaissance" class="form-select custom-select" id="perte_connaissance" onchange="setYesNoColor(this)">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="premiers_soins" class="form-label"><i class="fas fa-first-aid"></i> First Aid Provided</label>
                    <textarea name="premiers_soins" class="form-control" id="premiers_soins" rows="6" oninput="setInputColor(this)"></textarea>
                </div>

                <div class="mb-3">
                    <label for="refroidissement" class="form-label"><i class="fas fa-snowflake"></i> Cooling Applied</label>
                    <select name="refroidissement" class="form-select custom-select" id="refroidissement" onchange="setYesNoColor(this)">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="antiseptiques" class="form-label"><i class="fas fa-medkit"></i> Antiseptics Used</label>
                    <select name="antiseptiques" class="form-select custom-select" id="antiseptiques" onchange="setYesNoColor(this)">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="pansements_urgence" class="form-label"><i class="fas fa-band-aid"></i> Emergency Dressings Applied</label>
                    <select name="pansements_urgence" class="form-select custom-select" id="pansements_urgence" onchange="setYesNoColor(this)">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="autres_gestes" class="form-label"><i class="fas fa-tasks"></i> Other Actions Taken</label>
                    <textarea name="autres_gestes" class="form-control" id="autres_gestes" rows="6" oninput="setInputColor(this)"></textarea>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary me-md-2"><i class="fas fa-check"></i> Create Brûlure</button>
                    <a href="{{ route('admin.brulures.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function setInputColor(inputElement) {
        if (inputElement.value) {
            inputElement.style.backgroundColor = '#add8e6'; // Light blue for filled inputs
        } else {
            inputElement.style.backgroundColor = ''; // Reset background color if empty
        }
    }

    function setSelectColor(selectElement) {
        if (selectElement.value !== '') {
            selectElement.style.backgroundColor = 'grey'; // Set to grey if selected
            selectElement.style.color = 'white';
        } else {
            selectElement.style.backgroundColor = ''; // Reset color
        }
    }

    function setYesNoColor(selectElement) {
        if (selectElement.value === "1") { // "Yes" option
            selectElement.style.backgroundColor = 'green';
            selectElement.style.color = 'white';
        } else if (selectElement.value === "0") { // "No" option
            selectElement.style.backgroundColor = 'red';
            selectElement.style.color = 'white';
        } else {
            selectElement.style.backgroundColor = ''; // Reset color
        }
    }
</script>

<style>
    /* Custom Selector Styling */
    .custom-select {
        appearance: none; /* Remove default arrow */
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

    /* General Form Styling */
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
