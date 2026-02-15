@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="modern-heading">Ordonnance</h1>

    <!-- Doctor Information Section -->
    <div class="mb-4 doctor-info">
        <strong>Doctor Name:</strong> Benmammar Oussama<br>
        <strong>Service:</strong> Médecine Interne<br>
    </div>

    <!-- Patient Information Section -->
    <div class="mb-4 prescription-info">
        <strong>Patient Name:</strong> {{ $prescription->patient_name }}<br>
        <strong>Date:</strong> {{ $prescription->date }}<br>
        <strong>Etat:</strong> {{ $prescription->etat == 1 ? 'Filled' : 'Available' }}<br>
    </div>

    <h2 class="details-heading">Details Ordonnance</h2>

    <!-- Button Container for Print and Back -->
    <div class="mb-3 d-flex">
        <a href="{{ route('admin.prescriptions.print', $prescription->id) }}" class="btn btn-primary">
            <i class="fas fa-print"></i> Imprimer
        </a>
        <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-secondary back-button ml-2">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <!-- Prescription Details Table -->
    <table class="table table-hover table-striped prescription-table">
        <thead class="table-dark">
            <tr>
                <th scope="col">Medicament</th>
                <th scope="col">Amount</th>
                <th scope="col">Dosage</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescription->detailsPrescriptions as $detail)
                <tr>
                    <td>{{ $detail->medicament->name }}</td>
                    <td>{{ $detail->amount }}</td>
                    <td>{{ $detail->dosage }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Custom CSS -->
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

    .doctor-info {
        background-color: #e9f7fa; /* Light blue background for doctor info */
        border: 1px solid #b2ebf2; /* Border color */
        border-radius: 5px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .prescription-info {
        background-color: #f4dddd;
        border: 1px solid #ced4da;
        border-radius: 5px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .details-heading {
        font-size: 1.75rem;
        font-weight: 600;
        color: #34495e;
        margin-bottom: 15px;
    }

    .prescription-table {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .table-dark {
        background-color: #343a40;
        color: white;
    }

    .table-dark th {
        background-color: #495057;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(44, 62, 80, 0.1);
    }

    .back-button {
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .back-button:hover {
        background-color: #5a6268;
        transform: translateY(-2px);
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
</style>

<!-- Font Awesome for Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
@endsection
