@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center">CONSULTATION ET VISITE PRÉANESTHÉSIQUES</h2>

    <form action="{{ route('preanesthesie.store') }}" method="POST">
        @csrf

        <!-- Informations du Patient -->
        <div class="card p-3 mb-3">
            <h4>Informations du patient</h4>
            <div class="row">
                <div class="col-md-6">
                    <label>Nom patronymique :</label>
                    <input type="text" name="nom" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Prénom :</label>
                    <input type="text" name="prenom" class="form-control">
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-6">
                    <label>Nom de l’épouse :</label>
                    <input type="text" name="nom_epouse" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Date de naissance :</label>
                    <input type="date" name="date_naissance" class="form-control">
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-6">
                    <label>Sexe :</label>
                    <select name="sexe" class="form-control">
                        <option value="Homme">Homme</option>
                        <option value="Femme">Femme</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Consultation Anesthésie -->
        <div class="card p-3 mb-3">
            <h4>Consultation Anesthésique</h4>
            <div class="row">
                <div class="col-md-6">
                    <label>Médecin anesthésiste :</label>
                    <input type="text" name="medecin" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Date de consultation :</label>
                    <input type="date" name="date_consultation" class="form-control">
                </div>
            </div>

            <label>Lieu :</label>
            <div class="form-check">
                <input type="radio" name="lieu" value="Consultation" class="form-check-input">
                <label class="form-check-label">Consultation</label>
            </div>
            <div class="form-check">
                <input type="radio" name="lieu" value="Bloc" class="form-check-input">
                <label class="form-check-label">Bloc</label>
            </div>
            <div class="form-check">
                <input type="radio" name="lieu" value="Unité d'hospitalisation" class="form-check-input">
                <label class="form-check-label">Unité d’hospitalisation</label>
            </div>
        </div>

        <!-- Informations Opératoires -->
        <div class="card p-3 mb-3">
            <h4>Informations opératoires</h4>
            <div class="row">
                <div class="col-md-6">
                    <label>Nom de l’opérateur :</label>
                    <input type="text" name="operateur" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Date prévue de l’intervention :</label>
                    <input type="date" name="date_intervention" class="form-control">
                </div>
            </div>

            <label>Type d’intervention :</label>
            <input type="text" name="type_intervention" class="form-control">

            <label>Technique chirurgicale prévue :</label>
            <input type="text" name="technique_chirurgicale" class="form-control">
        </div>

        <!-- Circonstances de l’anesthésie -->
        <div class="card p-3 mb-3">
            <h4>Circonstances de l’anesthésie</h4>
            <div class="form-check">
                <input type="checkbox" name="circonstances[]" value="Programmé" class="form-check-input">
                <label class="form-check-label">Programmé</label>
            </div>
            <div class="form-check">
                <input type="checkbox" name="circonstances[]" value="Non programmé" class="form-check-input">
                <label class="form-check-label">Non programmé</label>
            </div>
            <div class="form-check">
                <input type="checkbox" name="circonstances[]" value="Urgence" class="form-check-input">
                <label class="form-check-label">Urgence</label>
            </div>
        </div>

        <!-- Antécédents médicaux et chirurgicaux -->
        <div class="card p-3 mb-3">
            <h4>Antécédents médicaux et chirurgicaux</h4>
            <label>Antécédents médicaux :</label>
            <textarea name="antecedents_medicaux" class="form-control"></textarea>

            <label>Antécédents chirurgicaux :</label>
            <textarea name="antecedents_chirurgicaux" class="form-control"></textarea>
        </div>

        <!-- Facteurs de risque d’anaphylaxie -->
        <div class="card p-3 mb-3">
            <h4>Facteurs de risque d’anaphylaxie</h4>
            <div class="form-check">
                <input type="checkbox" name="risques[]" value="Allergie à un médicament" class="form-check-input">
                <label class="form-check-label">Allergie à un médicament</label>
            </div>
            <div class="form-check">
                <input type="checkbox" name="risques[]" value="Allergie au latex" class="form-check-input">
                <label class="form-check-label">Allergie au latex</label>
            </div>
            <div class="form-check">
                <input type="checkbox" name="risques[]" value="Allergie alimentaire" class="form-check-input">
                <label class="form-check-label">Allergie alimentaire (avocat, banane, kiwi, sésame...)</label>
            </div>
        </div>

        <!-- Conclusion -->
        <div class="card p-3 mb-3">
            <h4>Conclusion</h4>
            <div class="form-check">
                <input type="checkbox" name="bilan_allergologique" value="Oui" class="form-check-input">
                <label class="form-check-label">Bilan allergologique préanesthésique : Oui</label>
            </div>
        </div>

        <!-- Bouton de soumission -->
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
