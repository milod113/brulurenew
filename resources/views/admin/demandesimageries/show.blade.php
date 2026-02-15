@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">Fiche d'Hospitalisation</h2>

    <div class="bg-white p-4 rounded shadow-sm">
        <!-- Patient Information -->
        <div class="mb-4">
            <h4 class="text-primaryy">Patient: {{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}</h4>
        </div>

        <!-- Hospitalisation Details Table -->
        <table class="table table-striped table-hover table-bordered">
            <tbody>
                <tr>
                    <th scope="row" class="text-secondary">Date Admission</th>
                    <td>{{ $hospitalisation->date_admission->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-secondary">Date Sortie</th>
                    <td>{{ $hospitalisation->date_sortie ? $hospitalisation->date_sortie->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-secondary">Motif Hospitalisation</th>
                    <td>{{ $hospitalisation->motif_hospitalisation }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-secondary">Service Hospitalisation</th>
                    <td>{{ $hospitalisation->service_hospitalisation }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-secondary">Chambre</th>
                    <td>{{ $hospitalisation->chambre }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-secondary">Lit</th>
                    <td>{{ $hospitalisation->lit }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-secondary">Médecin Traitant</th>
                    <td>{{ $hospitalisation->medecin_traitant }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-secondary">Notes</th>
                    <td>{{ $hospitalisation->notes }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Action Buttons -->
        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
            <a href="{{ route('admin.hospitalisations.edit', $hospitalisation->hospitalisation_id) }}" class="btn btn-warning me-md-2">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <a href="{{ route('admin.hospitalisations.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la Liste
            </a>
        </div>
    </div>
</div>

<style>
    /* Custom Styles */
    body {
        background-color: #f8f9fa;
    }

    .container {
        max-width: 800px;
    }

    .bg-white {
        background-color: #fff;
    }

    .shadow-sm {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .table {
        width: 100%;
        margin-bottom: 1rem;
        color: #212529;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        padding: 0.75rem;
        vertical-align: top;
        border-top: 1px solid #dee2e6;
    }

    .table thead th {
        vertical-align: bottom;
        border-bottom: 2px solid #dee2e6;
    }

    .table tbody + tbody {
        border-top: 2px solid #dee2e6;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.075);
    }

    .table-bordered {
        border: 1px solid #dee2e6;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
    }

    .text-primary {
        color: #007bff !important;
    }

    .container h2 {
    color: #5d768f !important;
}

    .text-primaryy {
        color: red !important;
    }

    .text-secondary {
        color: #6c757d !important;
    }

    .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }

    .btn-warning:hover {
        background-color: #e0a800;
        border-color: #d39e00;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #545b62;
    }

    .btn i {
        margin-right: 0.5rem;
    }
</style>
@endsection
