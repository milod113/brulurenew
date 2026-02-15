@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Patient</h1>
    <form action="{{ route('admin.patients.update', $patient->patient_id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $patient->nom }}" required>
        </div>

        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ $patient->prenom }}" required>
        </div>

        <div class="form-group">
            <label for="date_de_naissance">Date de Naissance</label>
            <input type="date" name="date_de_naissance" class="form-control" value="{{ $patient->date_de_naissance }}" required>
        </div>

        <div class="form-group">
            <label for="sexe">Sexe</label>
            <select name="sexe" class="form-control" required>
                <option value="">Select Sexe</option>
                <option value="Male" {{ $patient->sexe == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $patient->sexe == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="form-group">
            <label for="weight">Poids (en kg)</label>
            <input type="number" name="weight" class="form-control" placeholder="Poids" step="0.1" min="0" max="500" value=" {{ $patient->weight}}">
        </div>

        <div class="form-group">
            <label for="numero_dossier_medical">Numéro de Dossier Médical</label>
            <input type="text" name="numero_dossier_medical" class="form-control" value="{{ $patient->numero_dossier_medical }}">
        </div>

        <div class="form-group">
            <label for="adresse">Adresse</label>
            <input type="text" name="adresse" class="form-control" value="{{ $patient->adresse }}">
        </div>

        <div class="form-group">
            <label for="telephone">Téléphone</label>
            <input type="text" name="telephone" class="form-control" value="{{ $patient->telephone }}">
        </div>

        <div class="form-group">
            <label for="nom_contact_urgence">Nom Contact Urgence</label>
            <input type="text" name="nom_contact_urgence" class="form-control" value="{{ $patient->nom_contact_urgence }}">
        </div>

        <div class="form-group">
            <label for="telephone_contact_urgence">Téléphone Contact Urgence</label>
            <input type="text" name="telephone_contact_urgence" class="form-control" value="{{ $patient->telephone_contact_urgence }}">
        </div>

        <div class="form-group">
            <label for="allergies">Allergies</label>
            <textarea name="allergies" class="form-control">{{ $patient->allergies }}</textarea>
        </div>

        <div class="form-group">
            <label for="antecedents_medicaux">Antécédents Médicaux</label>
            <textarea name="antecedents_medicaux" class="form-control">{{ $patient->antecedents_medicaux }}</textarea>
        </div>

        <div class="form-group">
            <label for="antecedents_chirurgicaux">Antécédents Chirurgicaux</label>
            <textarea name="antecedents_chirurgicaux" class="form-control">{{ $patient->antecedents_chirurgicaux }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Patient</button>
    </form>
</div>
@endsection
