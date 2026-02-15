@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4"><i class="fas fa-user-plus"></i> Ajouter un Patient</h1>
    <form id="patientForm" action="{{ route('admin.patients.store') }}" method="POST">
        @csrf

        <div class="form-group mb-4">
            <label for="nom"><i class="fas fa-user"></i> Nom</label>
            <input type="text" name="nom" class="form-control" required oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="prenom"><i class="fas fa-user"></i> Prénom</label>
            <input type="text" name="prenom" class="form-control" required oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="date_de_naissance"><i class="fas fa-calendar-alt"></i> Date de Naissance</label>
            <input type="date" name="date_de_naissance" class="form-control" required oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="sexe"><i class="fas fa-venus-mars"></i> Sexe</label>
            <select name="sexe" class="form-control" required onchange="setSelectColor(this)">
                <option value="">Sélectionner le Sexe</option>
                <option value="Male">Homme</option>
                <option value="Female">Femme</option>
            </select>
        </div>

        <div class="form-group mb-4">
            <label for="weight"><i class="fas fa-weight"></i> Poids (en kg)</label>
            <input type="number" name="weight" id="weight" class="form-control" placeholder="Poids" step="0.1" min="0" max="500" required oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="diuresis_rate"><i class="fas fa-tint"></i> Taux de Diurèse (mL/kg/h)</label>
            <input type="number" name="diuresis_rate" id="diuresis_rate" class="form-control" placeholder="Taux de diurèse" step="0.1" min="0" value="1.5" oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="numero_dossier_medical"><i class="fas fa-file-medical"></i> Numéro de Dossier Médical</label>
            <input type="text" name="numero_dossier_medical" class="form-control" placeholder="Numéro de dossier médical" oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="adresse"><i class="fas fa-map-marker-alt"></i> Adresse</label>
            <input type="text" name="adresse" class="form-control" placeholder="Adresse du patient" oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="telephone"><i class="fas fa-phone"></i> Téléphone</label>
            <input type="text" name="telephone" class="form-control" placeholder="Numéro de téléphone" oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="nom_contact_urgence"><i class="fas fa-user-md"></i> Nom Contact Urgence</label>
            <input type="text" name="nom_contact_urgence" class="form-control" placeholder="Nom du contact d'urgence" oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="telephone_contact_urgence"><i class="fas fa-phone"></i> Téléphone Contact Urgence</label>
            <input type="text" name="telephone_contact_urgence" class="form-control" placeholder="Téléphone du contact d'urgence" oninput="setInputColor(this)">
        </div>

        <div class="form-group mb-4">
            <label for="allergies"><i class="fas fa-medkit"></i> Allergies</label>
            <select name="allergies" class="form-control" onchange="setSelectColor(this)">
                <option value="">Sélectionner une Allergie</option>
                <option value="Aucune">Aucune</option>
                <option value="Pénicilline">Pénicilline</option>
                <option value="Aspirine">Aspirine</option>
                <option value="Fruits de Mer">Fruits de Mer</option>
                <option value="Autre">Autre</option>
            </select>
        </div>

        <div class="form-group mb-4">
            <label for="antecedents_medicaux"><i class="fas fa-clinic-medical"></i> Antécédents Médicaux</label>
            <select name="antecedents_medicaux" class="form-control" onchange="setSelectColor(this)">
                <option value="">Sélectionner un Antécédent Médical</option>
                <option value="Aucun">Aucun</option>
                <option value="Diabète">Diabète</option>
                <option value="Hypertension">Hypertension</option>
                <option value="Maladies Cardiaques">Maladies Cardiaques</option>
                <option value="Maladies Pulmonaires">Maladies Pulmonaires</option>
                <option value="Autre">Autre</option>
            </select>
        </div>

        <div class="form-group mb-4">
            <label for="antecedents_chirurgicaux"><i class="fas fa-scalpel"></i> Antécédents Chirurgicaux</label>
            <select name="antecedents_chirurgicaux" class="form-control" onchange="setSelectColor(this)">
                <option value="">Sélectionner un Antécédent Chirurgical</option>
                <option value="Aucun">Aucun</option>
                <option value="Chirurgie Cardiaque">Chirurgie Cardiaque</option>
                <option value="Chirurgie Orthopédique">Chirurgie Orthopédique</option>
                <option value="Chirurgie Abdominale">Chirurgie Abdominale</option>
                <option value="Autre">Autre</option>
            </select>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Créer Patient</button>
            <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </form>

    <div id="diuresisResult" class="mt-3 text-center" style="display:none;">
        <h5>Diurèse Estimée: <span id="calculatedDiuresis"></span> mL/jour</h5>
    </div>
</div>

@section('scripts')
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

    document.getElementById('patientForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent form submission

        // Get weight and diuresis rate values
        const weight = parseFloat(document.getElementById('weight').value);
        const diuresisRate = parseFloat(document.getElementById('diuresis_rate').value) || 1.5; // Default rate

        // Calculate expected diuresis
        const expectedDiuresis = weight * diuresisRate * 24; // mL/day

        // Display the result
        document.getElementById('calculatedDiuresis').textContent = expectedDiuresis.toFixed(2);
        document.getElementById('diuresisResult').style.display = 'block';

        // Allow form submission after displaying the result
        this.submit();
    });
</script>
@endsection
@endsection
