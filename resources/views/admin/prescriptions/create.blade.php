@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Prescription</h1>
    <form action="{{ route('admin.prescriptions.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="date">Date of Prescription</label>
            <input type="date" name="date" class="form-control" id="date" required> <!-- Added id here -->
        </div>

        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Sélectionner l'Hospitalisation</label>
            <select name="id_hospitalisation" class="form-select custom-select" id="hospitalisation_id" required>
                <option value="">Sélectionner l'Hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}">
                        {{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }} (ID: {{ $hospitalisation->hospitalisation_id }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="personne_id" class="form-label">Sélectionner la Personne</label>
            <select name="id_personne" class="form-select custom-select" id="personne_id" required>
                <option value="">Sélectionner une Personne</option>
                @foreach($personnes as $personne)
                    <option value="{{ $personne->id }}">
                        {{ $personne->nom }} {{ $personne->prenom }} - Grade: {{ $personne->grade->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Create Prescription</button>
    </form>
</div>
@endsection
