@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="modern-heading">Créer un Rendez-vous</h1>

    <!-- Form to Create a Rendez-vous -->
    <form action="{{ route('admin.rendezvous.store') }}" method="POST">
        @csrf
        <input type="hidden" name="hospitalisation_id" value="{{ $hospitalisation->hospitalisation_id }}">

        <div class="row">
            <!-- Patient Field -->
            <div class="col-md-6 mb-3">
                <label for="user" class="form-label">Patient:</label>
                <input type="text" class="form-control" value="{{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}" disabled>
            </div>

            <!-- Date Field -->
<!-- Date Field -->
<div class="col-md-6 mb-3">
    <label for="date_rendez_vous" class="form-label">Date:</label>
    <input type="date" id="date_rendez_vous" name="date_rendez_vous" class="form-control @error('date_rendez_vous') is-invalid @enderror" value="{{ old('date_rendez_vous') }}">
    @error('date_rendez_vous')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

        </div>

        <div class="row">
            <!-- Heure Field -->
            <div class="col-md-6 mb-3">
                <label for="heure_rendez_vous" class="form-label">Heure:</label>
                <input type="time" id="heure_rendez_vous" name="heure_rendez_vous" class="form-control @error('heure_rendez_vous') is-invalid @enderror" value="{{ old('heure_rendez_vous') }}">
                @error('heure_rendez_vous')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Motif Field -->
            <div class="col-md-6 mb-3">
                <label for="motif" class="form-label">Motif:</label>
                <textarea id="motif" name="motif" class="form-control @error('motif') is-invalid @enderror">{{ old('motif') }}</textarea>
                @error('motif')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            <!-- Statut Field -->
            <div class="col-md-6 mb-3">
                <label for="statut" class="form-label">Statut:</label>
                <select id="statut" name="statut" class="form-select @error('statut') is-invalid @enderror">
                    <option value="en_attente" {{ old('statut') == 'en_attente' ? 'selected' : '' }}>En Attente</option>
                    <option value="confirmé" {{ old('statut') == 'confirmé' ? 'selected' : '' }}>Confirmé</option>
                    <option value="annulé" {{ old('statut') == 'annulé' ? 'selected' : '' }}>Annulé</option>
                </select>
                @error('statut')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Créer Rendez-vous
        </button>
    </form>
</div>

<style>
    .modern-heading {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        text-align: center;
        margin: 20px 0;
        position: relative;
        animation: fadeIn 1.5s ease-in-out;
    }

    .modern-heading::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: -5px;
        width: 50%;
        height: 3px;
        background: #2c3e50;
        transform: translateX(-50%) scaleX(0);
        transform-origin: center;
        transition: transform 0.5s ease-in-out;
    }

    .modern-heading:hover::after {
        transform: translateX(-50%) scaleX(1);
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translateY(-20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-select, .form-control {
        border-radius: 8px;
        border: 1px solid #ced4da;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-select:focus, .form-control:focus {
        border-color: #2c3e50;
        box-shadow: 0 0 5px rgba(44, 62, 80, 0.3);
    }

    .btn {
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 14px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-success {
        background-color: #28a745;
        border: none;
    }

    .btn-success:hover {
        background-color: #218838;
    }
</style>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
@endsection
