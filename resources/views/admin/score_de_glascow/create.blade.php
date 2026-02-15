@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Score de Glasgow</h1>

    <form action="{{ route('admin.glasgow_score.store') }}" method="POST" onsubmit="return validateForm()">
        @csrf

        <!-- Select Hospitalisation -->
        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Sélectionner l'Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select" id="hospitalisation_id" required>
                <option value="">Sélectionner l'Hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}">
                        {{ $hospitalisation->hospitalisation_id }} - {{ $hospitalisation->patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Ouverture des Yeux -->
        <div class="mb-3">
            <label for="ouverture_des_yeux" class="form-label">Ouverture des Yeux</label>
            <select class="form-select" id="ouverture_des_yeux" name="ouverture_des_yeux" required onchange="updateEyeOpening()">
                <option value="">Sélectionner...</option>
                <option value="4">Spontanée </option>
                <option value="3">À la commande verbale</option>
                <option value="2">À la douleur </option>
                <option value="1">Nulle </option>
            </select>
            <input type="hidden" name="ouverture_des_yeuxs" id="ouverture_des_yeuxs">
            <input type="text" class="form-control mt-2" id="eye_opening_display" readonly>
        </div>

        <!-- Réponse Verbale -->
        <div class="mb-3">
            <label for="reponse_verbale" class="form-label">Réponse Verbale</label>
            <select class="form-select" id="reponse_verbale" name="reponse_verbale" required onchange="updateVerbalResponse()">
                <option value="">Sélectionner...</option>
                <option value="5">Normale </option>
                <option value="4">Confuse </option>
                <option value="3">Incohérente </option>
                <option value="2">Incompréhensible</option>
                <option value="1">Nulle </option>
            </select>
            <input type="hidden" name="reponse_verbales" id="reponse_verbales">
            <input type="text" class="form-control mt-2" id="verbal_response_display" readonly>
        </div>

        <!-- Réponse Motrice -->
        <div class="mb-3">
            <label for="reponse_motrice" class="form-label">Réponse Motrice</label>
            <select class="form-select" id="reponse_motrice" name="reponse_motrice" required onchange="updateMotorResponse()">
                <option value="">Sélectionner...</option>
                <option value="6">Obéissante </option>
                <option value="5">Réaction orientée </option>
                <option value="4">Type de décortication </option>
                <option value="3">Type de décérébration </option>
                <option value="1">Nulle (1)</option>
            </select>
            <input type="hidden" name="reponse_motrices" id="reponse_motrices">
            <input type="text" class="form-control mt-2" id="motor_response_display" readonly>
        </div>

        <!-- Score Total de Glasgow -->
        <div class="mb-3">
            <label for="score_total" class="form-label">Score Total de Glasgow</label>
            <input type="number" class="form-control" id="score_total" name="score_total" placeholder="Calculé automatiquement" readonly>
        </div>

        <button type="submit" class="btn btn-success">Sauvegarder</button>
    </form>
</div>

<script>
    document.getElementById('ouverture_des_yeux').addEventListener('change', calculateTotal);
    document.getElementById('reponse_verbale').addEventListener('change', calculateTotal);
    document.getElementById('reponse_motrice').addEventListener('change', calculateTotal);

    function updateEyeOpening() {
        const eyeOpeningSelect = document.getElementById('ouverture_des_yeux');
        const selectedText = eyeOpeningSelect.options[eyeOpeningSelect.selectedIndex].text;
        document.getElementById('eye_opening_display').value = selectedText;
        document.getElementById('ouverture_des_yeuxs').value = selectedText; // Save description
    }

    function updateVerbalResponse() {
        const verbalResponseSelect = document.getElementById('reponse_verbale');
        const selectedText = verbalResponseSelect.options[verbalResponseSelect.selectedIndex].text;
        document.getElementById('verbal_response_display').value = selectedText;
        document.getElementById('reponse_verbales').value = selectedText; // Save description
    }

    function updateMotorResponse() {
        const motorResponseSelect = document.getElementById('reponse_motrice');
        const selectedText = motorResponseSelect.options[motorResponseSelect.selectedIndex].text;
        document.getElementById('motor_response_display').value = selectedText;
        document.getElementById('reponse_motrices').value = selectedText; // Save description
    }

    function calculateTotal() {
        const eyeOpening = parseInt(document.getElementById('ouverture_des_yeux').value) || 0;
        const verbalResponse = parseInt(document.getElementById('reponse_verbale').value) || 0;
        const motorResponse = parseInt(document.getElementById('reponse_motrice').value) || 0;

        const total = eyeOpening + verbalResponse + motorResponse;
        document.getElementById('score_total').value = total;
    }

    function validateForm() {
        const total = parseInt(document.getElementById('score_total').value) || 0;
        if (total < 3 || total > 15) {
            alert('Le score total doit être compris entre 3 et 15.');
            return false;
        }
        return true;
    }
</script>

<style>
    body {
        background-color: #f8f9fa;
    }

    .container {
        max-width: 800px;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    .form-control, .form-select {
        border-radius: 0.5rem;
    }
</style>
@endsection
