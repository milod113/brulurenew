@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Burn Classification</h1>

    <form action="{{ route('admin.classification_burn.store') }}" method="POST" onsubmit="return validateForm()">
        @csrf

        <!-- Select Hospitalisation -->
        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Select Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select" id="hospitalisation_id" required onchange="fetchPatientAge()">
                <option value="">Select Hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}">
                        {{ $hospitalisation->hospitalisation_id }} - {{ $hospitalisation->patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Display Patient Age -->
        <div id="patient-age-container" class="alert alert-info" style="display:none;"></div>

        <!-- Surface Corporelle Brulée -->
        <div class="mb-3">
            <label for="surface_corporelle_brulee" class="form-label">Surface Corporelle Brulée (%)</label>
            <input type="number" class="form-control text-red-bold" id="surface_corporelle_brulee" name="surface_corporelle_brulee" placeholder="This percentage is calculated automatically" required min="0" max="100" readonly>
        </div>

        <!-- Anterior Body Parts -->
        <div class="card mb-3">
            <div class="card-body">
                <h3 class="card-title"><i class="fas fa-user-headset"></i> Face Antérieure</h3>

                @foreach(['tete' => 4.5, 'cou' => 4.5, 'membre_sup' => 9, 'membre_inf' => 9, 'torse_ant' => 18, 'perinee' => 1] as $part => $value)
                    <div class="mb-3">
                        <label for="{{ $part }}" class="form-label">{{ ucfirst($part) }} (%)</label>
                        <input type="number" class="form-control" id="{{ $part }}" name="{{ $part }}" value="0" readonly>
                    </div>
                    <label class="form-check-label">Injury?</label>
                    <select class="form-select" id="{{ $part }}_injury" name="{{ $part }}_injury" onchange="handleInjurySelection('{{ $part }}', {{ $value }})">
                        <option value="0">No</option>
                        <option value="{{ $value }}">Yes</option>
                    </select>
                @endforeach
            </div>
        </div>

        <!-- Posterior Body Parts -->
        <div class="card mb-3">
            <div class="card-body">
                <h3 class="card-title"><i class="fas fa-user-headset"></i> Face Postérieure</h3>

                @foreach(['membre_sup_gauche' => 9, 'membre_inf_gauche' => 9, 'torse_post' => 18, 'dos' => 18] as $part => $value)
                    <div class="mb-3">
                        <label for="{{ $part }}" class="form-label">{{ ucfirst($part) }} (%)</label>
                        <input type="number" class="form-control" id="{{ $part }}" name="{{ $part }}" value="0" readonly>
                    </div>
                    <label class="form-check-label">Injury?</label>
                    <select class="form-select" id="{{ $part }}_injury" name="{{ $part }}_injury" onchange="handleInjurySelection('{{ $part }}', {{ $value }})">
                        <option value="0">No</option>
                        <option value="{{ $value }}">Yes</option>
                    </select>
                @endforeach
            </div>
        </div>

        <!-- Total Percentage -->
        <div class="mb-3">
            <label for="score_glascow" class="form-label">Total Surface Corporelle Brulée (%)</label>
            <input type="number" class="form-control total-percentage" id="score_glascow" name="score_glascow" placeholder="This percentage is calculated automatically" min="0" max="100" readonly>
        </div>

        <!-- Indice de Baux Calculation -->
        <div class="mb-3">
            <label for="indice_de_baux" class="form-label">Indice de Baux</label>
            <input type="number" class="form-control" id="indice_de_baux" name="indice_de_baux" placeholder="Calculated automatically" readonly>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>

<script>
    function fetchPatientAge() {
        const hospitalisationId = document.getElementById('hospitalisation_id').value;
        const ageContainer = document.getElementById('patient-age-container');

        if (hospitalisationId) {
            fetch(`/api/hospitalisation/${hospitalisationId}/age`)
                .then(response => response.json())
                .then(data => {
                    if (data.age) {
                        ageContainer.innerHTML = `Age of Patient: ${data.age} years<br>Medical History: ${data.antecedents_medicaux}`;
                        ageContainer.style.display = 'block'; // Show age container
                        calculateIndiceDeBaux(data.antecedents_medicaux); // Pass antecedents to the calculation
                    } else {
                        ageContainer.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error fetching age:', error);
                    ageContainer.style.display = 'none'; // Hide age container on error
                });
        } else {
            ageContainer.style.display = 'none'; // Hide if no hospitalisation is selected
        }
    }

    function handleInjurySelection(part, value) {
        const injurySelect = document.getElementById(part + '_injury');
        const partInput = document.getElementById(part);
        const injuryValue = parseFloat(injurySelect.value);

        // If "Yes" is selected, set the corresponding percentage value and change the color to red
        if (injuryValue > 0) {
            partInput.value = value; // Show the value in the input
            injurySelect.style.backgroundColor = 'red'; // Change background color to red
            injurySelect.style.color = 'white'; // Change text color to white for better visibility
        } else {
            partInput.value = 0; // Reset to 0 if "No"
            injurySelect.style.backgroundColor = ''; // Reset background color
            injurySelect.style.color = ''; // Reset text color
        }

        calculateTotal(); // Update total after selection
    }

    function calculateTotal() {
        const parts = [
            'tete',
            'cou',
            'membre_sup',
            'membre_inf',
            'torse_ant',
            'perinee',
            'membre_sup_gauche',
            'membre_inf_gauche',
            'torse_post',
            'dos'
        ];

        let total = 0;
        parts.forEach(part => {
            total += parseFloat(document.getElementById(part).value) || 0; // Sum all body parts
        });

        document.getElementById('score_glascow').value = total.toFixed(2);
        document.getElementById('surface_corporelle_brulee').value = total.toFixed(2);

        // Recalculate Indice de Baux after total calculation
        const ageContainer = document.getElementById('patient-age-container');
        const ageText = ageContainer.textContent;
        const ageMatch = ageText.match(/(\d+)/); // Extract age from the text
        const age = ageMatch ? parseInt(ageMatch[1]) : 0; // Default to 0 if not found
        const antecedentsMedicaux = ageContainer.innerHTML.includes('Medical History: ')
            ? ageContainer.innerHTML.split('Medical History: ')[1]
            : 'aucune'; // Default to 'aucune' if not found

        calculateIndiceDeBaux(antecedentsMedicaux); // Call the updated function
    }

    function calculateIndiceDeBaux(antecedentsMedicaux) {
        const ageContainer = document.getElementById('patient-age-container');
        const ageText = ageContainer.textContent;
        const ageMatch = ageText.match(/(\d+)/); // Extract age from the text
        const age = ageMatch ? parseInt(ageMatch[1]) : 0; // Default to 0 if not found
        const surfaceBrulee = parseFloat(document.getElementById('surface_corporelle_brulee').value) || 0;

        // Calculate Indice de Baux
        let indiceDeBaux = age + surfaceBrulee;

        // Check if antecedents médicaux is not "aucune"
        if (antecedentsMedicaux && antecedentsMedicaux.toLowerCase() !== 'aucune') {
            indiceDeBaux += 15; // Add 15 if there are medical antecedents
        }

        document.getElementById('indice_de_baux').value = indiceDeBaux.toFixed(2);
    }

    function validateForm() {
        const total = parseFloat(document.getElementById('score_glascow').value) || 0;
        if (total > 100) {
            alert('Total percentage cannot exceed 100%. Please adjust your entries.');
            return false;
        }
        return true;
    }

    calculateTotal(); // Initial calculation on page load
</script>

<style>
    body {
        background-color: #f8f9fa;
    }

    .container {
        max-width: 800px;
    }

    .text-red-bold {
        color: red;
        font-weight: bold;
    }

    .total-percentage {
        color: red;
        font-weight: bold;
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
</style>
@endsection
