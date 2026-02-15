@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">Edit Brûlure</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.brulures.update', $brulure->brulure_id) }}" method="POST" class="bg-light p-4 rounded shadow-sm">
        @csrf
        @method('PATCH') <!-- Use PATCH for updates -->

        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Select Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select custom-select" id="hospitalisation_id" required>
                <option value="">Select Hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}"
                        {{ $hospitalisation->hospitalisation_id == $brulure->hospitalisation_id ? 'selected' : '' }}>
                        {{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="date_accident" class="form-label">Date of Accident</label>
            <input type="date" name="date_accident" class="form-control" id="date_accident" value="{{ $brulure->date_accident->format('Y-m-d') }}" required>
        </div>

        <div class="mb-3">
            <label for="lieu_accident" class="form-label">Location of Accident</label>
            <select name="lieu_accident" class="form-select custom-select" id="lieu_accident" required>
                <option value="domicile" {{ $brulure->lieu_accident == 'domicile' ? 'selected' : '' }}>Domicile</option>
                <option value="travail" {{ $brulure->lieu_accident == 'travail' ? 'selected' : '' }}>Travail</option>
                <option value="exterieur" {{ $brulure->lieu_accident == 'exterieur' ? 'selected' : '' }}>Extérieur</option>
                <!-- Add more options as necessary -->
            </select>
        </div>

        <div class="mb-3">
            <label for="cause_brulure" class="form-label">Cause of Burn</label>
            <select name="cause_brulure" class="form-select custom-select" id="cause_brulure" required>
                <option value="thermique" {{ $brulure->cause_brulure == 'thermique' ? 'selected' : '' }}>Thermique</option>
                <option value="chimique" {{ $brulure->cause_brulure == 'chimique' ? 'selected' : '' }}>Chimique</option>
                <option value="electrique" {{ $brulure->cause_brulure == 'electrique' ? 'selected' : '' }}>Électrique</option>
                <option value="radiation" {{ $brulure->cause_brulure == 'radiation' ? 'selected' : '' }}>Radiation</option>
                <!-- Add more options as necessary -->
            </select>
        </div>

        <div class="mb-3">
            <label for="agent_responsable" class="form-label">Responsible Agent</label>
            <select name="agent_responsable" class="form-select custom-select" id="agent_responsable">
                <option value="feu" {{ $brulure->agent_responsable == 'feu' ? 'selected' : '' }}>Feu</option>
                <option value="liquide_chaud" {{ $brulure->agent_responsable == 'liquide_chaud' ? 'selected' : '' }}>Liquide Chaud</option>
                <option value="produit_chimique" {{ $brulure->agent_responsable == 'produit_chimique' ? 'selected' : '' }}>Produit Chimique</option>
                <option value="substance_corrosive" {{ $brulure->agent_responsable == 'substance_corrosive' ? 'selected' : '' }}>Substance Corrosive</option>
                <!-- Add more options as necessary -->
            </select>
        </div>

        <div class="mb-3">
            <label for="duree_exposition" class="form-label">Duration of Exposure (in minutes)</label>
            <input type="number" name="duree_exposition" class="form-control" id="duree_exposition" value="{{ $brulure->duree_exposition }}">
        </div>

        <div class="mb-3">
            <label for="perte_connaissance" class="form-label">Loss of Consciousness</label>
            <select name="perte_connaissance" class="form-select custom-select" id="perte_connaissance">
                <option value="0" {{ $brulure->perte_connaissance ? '' : 'selected' }}>No</option>
                <option value="1" {{ $brulure->perte_connaissance ? 'selected' : '' }}>Yes</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="premiers_soins" class="form-label">First Aid Provided</label>
            <textarea name="premiers_soins" class="form-control" id="premiers_soins" rows="6">{{ $brulure->premiers_soins }}</textarea>
        </div>

        <div class="mb-3">
            <label for="refroidissement" class="form-label">Cooling Applied</label>
            <select name="refroidissement" class="form-select custom-select" id="refroidissement">
                <option value="0" {{ $brulure->refroidissement ? '' : 'selected' }}>No</option>
                <option value="1" {{ $brulure->refroidissement ? 'selected' : '' }}>Yes</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="antiseptiques" class="form-label">Antiseptics Used</label>
            <select name="antiseptiques" class="form-select custom-select" id="antiseptiques">
                <option value="0" {{ $brulure->antiseptiques ? '' : 'selected' }}>No</option>
                <option value="1" {{ $brulure->antiseptiques ? 'selected' : '' }}>Yes</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="pansements_urgence" class="form-label">Emergency Dressings Applied</label>
            <select name="pansements_urgence" class="form-select custom-select" id="pansements_urgence">
                <option value="0" {{ $brulure->pansements_urgence ? '' : 'selected' }}>No</option>
                <option value="1" {{ $brulure->pansements_urgence ? 'selected' : '' }}>Yes</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="autres_gestes" class="form-label">Other Actions Taken</label>
            <textarea name="autres_gestes" class="form-control" id="autres_gestes" rows="6">{{ $brulure->autres_gestes }}</textarea>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-primary me-md-2">Update Brûlure</button>
            <a href="{{ route('admin.brulures.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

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
