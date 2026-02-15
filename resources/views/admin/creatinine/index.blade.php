@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg p-4">
        <h3 class="mb-4 text-primary"><i class="fas fa-vial"></i> Liste des Créatinines</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.creatinine.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter une mesure
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nom du Patient</th>
                        <th>Poids (kg)</th>
                        <th>Créatinine (mg/dL)</th>
                        <th>mdrd (mg/dL)</th>
                        <th>Clairance Cockcroft-Gault (mL/min)</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($creatinine as $entry)
                        @php
                            $patient = $entry->hospitalisation->patient;
                            $age = \Carbon\Carbon::parse($patient->date_de_naissance)->age;
                            $sex = ($patient->sex === 'M') ? 'Homme' : 'Femme';
                            $weight = $patient->weight ?? 'N/A';
                            $creatinine_value = $entry->creatinine_value;
                            $mdrd = $entry->mdrd;
                            $cockcroft_gault = $entry->cockcroft_gault ?? 'N/A';

                       @endphp
                        <tr>
                            <td>{{ $patient->prenom }} {{ $patient->nom }}</td>
                            <td>{{ $weight }}</td>
                            <td>{{ $creatinine_value }} mg/dL</td>
                            <td>{{ $mdrd }} mg/dL</td>
                            <td>{{ $cockcroft_gault }} mL/min</td>
                            <td>{{ $entry->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('admin.creatinine.show', $entry->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                                <form action="{{ route('admin.creatinine.destroy', $entry->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette entrée ?')">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- FontAwesome pour les icônes -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Styles CSS pour une meilleure lisibilité -->
<style>
    .table th, .table td {
        text-align: center;
        vertical-align: middle;
    }
    .btn-sm {
        padding: 5px 10px;
    }
    .table-responsive {
        max-height: 500px;
        overflow-y: auto;
    }
</style>

@endsection
