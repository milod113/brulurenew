@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Modifier le Score de Glasgow</h1>

    <form action="{{ route('admin.glasgow_score.update', $glasgowScore->id) }}" method="POST" onsubmit="return validateForm()">
        @csrf
        @method('PATCH')

        <!-- Select Hospitalisation -->
        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Sélectionner l'Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select" id="hospitalisation_id" required>
                <option value="">Sélectionner l'Hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}"
                        {{ $hospitalisation->hospitalisation_id == $glasgowScore->hospitalisation_id ? 'selected' : '' }}>
                        {{ $hospitalisation->hospitalisation_id }} - {{ $hospitalisation->patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Ouverture des Yeux -->
        <div class="mb-3">
            <label for="ouverture_des_yeux" class="form-label">Ouverture des Yeux</label>
            <select class="form-select" id="ouverture_des_yeux" name="ouverture_des_yeux" required>
                <option value="">Sélectionner...</option>
                <option value="4" {{ $glasgowScore->ouverture_des_yeux == 4 ? 'selected' : '' }}>Spontanée (4)</option>
                <option value="3" {{ $glasgowScore->ouverture_des_yeux == 3 ? 'selected' : '' }}>À la commande verbale (3)</option>
                <option value="2" {{ $glasgowScore->ouverture_des_yeux == 2 ? 'selected' : '' }}>À la douleur (2)</option>
                <option value="1" {{ $glasgowScore->ouverture_des_yeux == 1 ? 'selected' : '' }}>Nulle (1)</option>
            </select>
        </div>

        <!-- Réponse Verbale -->
        <div class="mb-3">
            <label for="reponse_verbale" class="form-label">Réponse Verbale</label>
            <select class="form-select" id="reponse_verbale" name="reponse_verbale" required>
                <option value="">Sélectionner...</option>
                <option value="5" {{ $glasgowScore->reponse_verbale == 5 ? 'selected' : '' }}>Normale (5)</option>
                <option value="4" {{ $glasgowScore->reponse_verbale == 4 ? 'selected' : '' }}>Confuse (4)</option>
                <option value="3" {{ $glasgowScore->reponse_verbale == 3 ? 'selected' : '' }}>Incohérente (3)</option>
                <option value="2" {{ $glasgowScore->reponse_verbale == 2 ? 'selected' : '' }}>Incompréhensible (2)</option>
                <option value="1" {{ $glasgowScore->reponse_verbale == 1 ? 'selected' : '' }}>Nulle (1)</option>
            </select>
        </div>

        <!-- Réponse Motrice -->
        <div class="mb-3">
            <label for="reponse_motrice" class="form-label">Réponse Motrice</label>
            <select class="form-select" id="reponse_motrice" name="reponse_motrice" required>
                <option value="">Sélectionner...</option>
                <option value="6" {{ $glasgowScore->reponse_motrice == 6 ? 'selected' : '' }}>Obéissante (6)</option>
                <option value="5" {{ $glasgowScore->reponse_motrice == 5 ? 'selected' : '' }}>Réaction orientée (5)</option>
                <option value="4" {{ $glasgowScore->reponse_motrice == 4 ? 'selected' : '' }}>Type de décortication (4)</option>
                <option value="3" {{ $glasgowScore->reponse_motrice == 3 ? 'selected' : '' }}>Type de décérébration (3)</option>
                <option value="1" {{ $glasgowScore->reponse_motrice == 1 ? 'selected' : '' }}>Nulle (1)</option>
            </select>
        </div>

        <!-- Score Total de Glasgow -->
        <div class="mb-3">
            <label for="score_total" class="form-label">Score Total de Glasgow</label>
            <input type="number" class="form-control" id="score_total" name="score_total" value="{{ $glasgowScore->score_total }}" placeholder="Calculé automatiquement" readonly>
        </div>



        <button type="submit" class="btn btn-success">Sauvegarder</button>
    </form>
</div>

<script>
    document.getElementById('ouverture_des_yeux').addEventListener('change', calculateTotal);
    document.getElementById('reponse_verbale').addEventListener('input', calculateTotal);
    document.getElementById('reponse_motrice').addEventListener('input', calculateTotal);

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
