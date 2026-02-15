@extends('layouts.print')

@section('content')
<div class="container">
    <!-- Logo et informations de l'hôpital -->
    <div class="text-center">
        <img src="{{ asset('images/logo.png') }}" alt="Logo de l'hôpital" class="hospital-logo">
        <h3 class="mb-1">Centre Hospitalo Universitaire Tlemcen</h3>
        <p><strong>Service :</strong> Chirurgie Plastique, Reconstructrice et Brûlés</p>
        <hr>
    </div>

    <!-- Informations du patient -->
    <div class="patient-info">
        @php
            use Carbon\Carbon;
            $dateNaissance = $prescription->hospitalisation->patient->date_de_naissance;
            $age = Carbon::parse($dateNaissance)->age;
        @endphp

        <p><strong>Patient :</strong> {{ $prescription->hospitalisation->patient->prenom }} {{ $prescription->hospitalisation->patient->nom }}</p>
        <p><strong>Âge :</strong> {{ $age }} ans</p>
        <p><strong>Médecin Prescrivant :</strong> {{ $prescription->personne->nom }} {{ $prescription->personne->prenom }}</p>
        <p><strong>Date :</strong> {{ $prescription->date }}</p>
    </div>

    <h5 class="text-center mt-3">Ordonnance Médicale</h5>

    <!-- Tableau des médicaments prescrits -->
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Médicament</th>
                <th>Forme</th>
                <th>Dosage</th>
                <th>Quantité</th>
                <th>Fréquence</th>
            </tr>
        </thead>
        <tbody>
            @foreach($details as $detail)
                <tr>
                    <td>{{ $detail->medicament->name }}</td>
                    <td>{{ $detail->forme->nom ?? 'N/A' }}</td>
                    <td>{{ $detail->dosage->dosage }} {{ $detail->dosage->unite }}</td>
                    <td>{{ $detail->amount }}</td>
                    <td>{{ $detail->frequency }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Imprimer</button>
    </div>
</div>

<!-- Styles personnalisés -->
<style>
    body {
        font-family: 'Arial', sans-serif;
        background: white;
    }

    .container {
        max-width: 700px;
        margin: auto;
        padding: 20px;
        background: white;
        border: 1px solid #ddd;
    }

    .hospital-logo {
        width: 100px;
        height: auto;
        display: block;
        margin: 0 auto 10px auto;
    }

    h2, h3 {
        font-weight: bold;
    }

    .patient-info {
        border: 1px solid #ddd;
        padding: 10px;
        margin-bottom: 15px;
        background: #f9f9f9;
        border-radius: 5px;
    }

    table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }

    .table-dark th {
        background-color: #343a40;
        color: white;
    }

    @media print {
        button {
            display: none;
        }
        .container {
            border: none;
        }
        .hospital-logo {
            width: 80px;
        }
    }
</style>

@endsection
