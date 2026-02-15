@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg p-4" style="max-width: 600px; margin: auto; border-radius: 15px; background: #f8f9fa;">
        <h3 class="text-center mb-4 text-primary fw-bold"><i class="fas fa-calculator"></i> Formule de Cockroft & Gault and MDRD</h3>

        <form id="clearanceForm" action="{{ route('admin.creatinine.store') }}" method="POST">
            @csrf

            <!-- Hospitalisation Dropdown -->
            <div class="mb-4">
                <label for="hospitalisationSelect" class="form-label fw-bold"><i class="fas fa-hospital"></i> Sélectionnez une Hospitalisation</label>
                <select class="form-select p-3" name="hospitalisation_id" id="hospitalisationSelect" required onchange="updatePatientDetails()">
                    <option value="">-- Sélectionnez --</option>
                    @foreach($hospitalisations as $hospitalisation)
                        <option value="{{ $hospitalisation->hospitalisation_id }}"
                                data-weight="{{ $hospitalisation->patient->weight }}"
                                data-birthdate="{{ $hospitalisation->patient->date_de_naissance }}"
                                data-sex="{{ $hospitalisation->patient->sexe }}">
                            {{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Patient Details -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold"><i class="fas fa-venus-mars"></i> Sexe</label>
                    <input type="text" id="patientSex" class="form-control p-3" readonly style="background: #e9ecef;">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold"><i class="fas fa-birthday-cake"></i> Âge</label>
                    <input type="text" id="patientAge" class="form-control p-3" readonly style="background: #e9ecef;">
                </div>
            </div>

            <!-- Creatinine Input -->
            <div class="mb-4">
                <label for="creatinine" class="form-label fw-bold"><i class="fas fa-flask"></i> Valeur de la Créatinine (µmol/l)</label>
                <input type="number" name="creatinine_value" id="creatinine" class="form-control p-3" step="0.01" required>
            </div>

            <!-- Calculate Button -->
            <div class="text-center mb-4">
                <button type="button" class="btn btn-info w-100 p-3 fw-bold" id="calculateBtn"><i class="fas fa-calculator"></i> Calculer</button>
            </div>

            <!-- Result Display -->
            <div class="mb-4">
                <label for="result" class="form-label fw-bold"><i class="fas fa-chart-line"></i> Résultat Cockcroft-Gault (mL/min)</label>
                <input type="text" name="cockcroft_gault" id="result" class="form-control p-3" readonly style="background: #e9ecef;">
            </div>

            <!-- MDRD Result Display -->
            <div class="mb-4">
                <label for="mdrdResult" class="form-label fw-bold"><i class="fas fa-chart-line"></i> Résultat MDRD (mL/min)</label>
                <input type="text" name="mdrd" id="mdrdResult" class="form-control p-3" readonly style="background: #e9ecef;">
            </div>

            <!-- Message Display -->
            <div class="mb-4">
                <div id="message" class="alert text-center p-3" style="display:none;"></div>
            </div>

            <!-- Cockcroft-Gault Interpretation Display -->
            <div class="mb-4">
                <h5 class="fw-bold"><i class="fas fa-info-circle"></i> Interprétation selon Cockcroft & Gault</h5>
                <div id="clearanceInterpretation" class="alert text-center p-3" style="display:none;"></div>
            </div>

            <!-- MDRD Interpretation Display -->
            <div class="mb-4">
                <h5 class="fw-bold"><i class="fas fa-info-circle"></i> Interprétation selon MDRD</h5>
                <div id="mdrdInterpretation" class="alert text-center p-3" style="display:none;"></div>
            </div>

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit" class="btn btn-success w-100 p-3 fw-bold"><i class="fas fa-paper-plane"></i> Soumettre</button>
            </div>
        </form>
    </div>
</div>

<script>
    function updatePatientDetails() {
        const selectedOption = document.querySelector('#hospitalisationSelect option:checked');
        const birthdate = selectedOption.getAttribute('data-birthdate');
        const weight = parseFloat(selectedOption.getAttribute('data-weight'));
        const sex = selectedOption.getAttribute('data-sex');

        const age = new Date().getFullYear() - new Date(birthdate).getFullYear();
        document.getElementById('patientSex').value = sex.charAt(0).toUpperCase() + sex.slice(1);
        document.getElementById('patientAge').value = age;
        document.getElementById('creatinine').setAttribute('data-age', age);
        document.getElementById('creatinine').setAttribute('data-weight', weight);
        document.getElementById('creatinine').setAttribute('data-sex', sex);
    }

    document.getElementById('calculateBtn').addEventListener('click', function() {
        const age = parseInt(document.getElementById('creatinine').getAttribute('data-age'));
        const weight = parseFloat(document.getElementById('creatinine').getAttribute('data-weight'));
        const sex = document.getElementById('creatinine').getAttribute('data-sex');
        const creatinine = parseFloat(document.getElementById('creatinine').value);
        let clearance, mdrd;

        // Calculate Cockcroft-Gault clearance
        if (sex === 'Male') {
            clearance = (1.23 * weight * (140 - age)) / creatinine;
        } else {
            clearance = (1.04 * weight * (140 - age)) / creatinine;
        }

        // Calculate MDRD
        mdrd = 186 * Math.pow(creatinine * 0.0113, -1.154) * Math.pow(age, -0.203);
        if (sex === 'female') {
            mdrd *= 0.742;
        }

        // Display results
        document.getElementById('result').value = clearance.toFixed(2);
        document.getElementById('mdrdResult').value = mdrd.toFixed(2);

        const messageElement = document.getElementById('message');
        messageElement.style.display = 'block';

        // Display message for clearance
        const clearanceInterpretation = document.getElementById('clearanceInterpretation');
        clearanceInterpretation.style.display = 'block';

        if (clearance >= 80 && clearance <= 120) {
            clearanceInterpretation.textContent = "Valeurs normales";
            clearanceInterpretation.className = "alert alert-success";
        } else if (clearance >= 60 && clearance < 80) {
            clearanceInterpretation.textContent = "Insuffisance rénale légère";
            clearanceInterpretation.className = "alert alert-warning";
        } else if (clearance >= 30 && clearance < 60) {
            clearanceInterpretation.textContent = "Insuffisance rénale modérée";
            clearanceInterpretation.className = "alert alert-warning";
        } else {
            clearanceInterpretation.textContent = "Insuffisance rénale sévère";
            clearanceInterpretation.className = "alert alert-danger";
        }

        // Interpret MDRD result
        const mdrdInterpretation = document.getElementById('mdrdInterpretation');
        mdrdInterpretation.style.display = 'block';

        if (mdrd >= 90) {
            mdrdInterpretation.textContent = "DFG normal. Aucune action requise.";
            mdrdInterpretation.className = "alert alert-success";
        } else if (mdrd >= 60 && mdrd < 90) {
            mdrdInterpretation.textContent = "Insuffisance rénale légère. Suivi recommandé.";
            mdrdInterpretation.className = "alert alert-warning";
        } else if (mdrd >= 30 && mdrd < 60) {
            mdrdInterpretation.textContent = "Insuffisance rénale modérée. Surveillance plus étroite requise, début potentiel de traitement.";
            mdrdInterpretation.className = "alert alert-warning";
        } else {
            mdrdInterpretation.textContent = "Insuffisance rénale sévère. Peut nécessiter une dialyse ou une transplantation.";
            mdrdInterpretation.className = "alert alert-danger";
        }
    });
</script>
@endsection
