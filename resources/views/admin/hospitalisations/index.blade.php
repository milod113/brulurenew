@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Hospitalisations</h1>
    <h2 class="modern-heading2">Service de chirurgie plastique, reconstructrice et brûlés</h2>

    <!-- Add Hospitalisation Button -->
    <a href="{{ route('admin.hospitalisations.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Add Hospitalisation
    </a>

    <!-- Filter Section (Optional) -->
    <div class="filter-section mb-4">
        <form method="GET" action="{{ route('admin.hospitalisations.index') }}">
            <div class="row align-items-end">
                <!-- Filter by Patient Name -->
                <div class="col-md-8 mb-3">
                    <label for="patient_name" class="form-label">Filter by Patient Name:</label>
                    <input type="text" name="patient_name" id="patient_name" class="form-control" value="{{ request('patient_name') }}">
                </div>

                <!-- Filter Button -->
                <div class="col-md-4 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Hospitalisations Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Patient</th>
                    <th scope="col">Date Admission</th>
                    <th scope="col">Date Sortie</th>
                    <th scope="col">Motif Hospitalisation</th>
                    <th scope="col">Sortie</th> <!-- New Sortie Column -->
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hospitalisations as $hospitalisation)
                <tr>
                    <td>{{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}</td>
                    <td>{{ \Carbon\Carbon::parse($hospitalisation->date_admission)->format('d/m/Y') }}</td>
                    <td>{{ $hospitalisation->date_sortie ? \Carbon\Carbon::parse($hospitalisation->date_sortie)->format('d/m/Y') : 'N/A' }}</td>
                    <td>{{ $hospitalisation->motif_hospitalisation }}</td>
                    <td style="background-color: {{ $hospitalisation->sortie ? 'red' : 'green' }}; color: white;">
                        {{ $hospitalisation->sortie ? 'True' : 'False' }}
                    </td>
                    <td>
                        <a href="{{ route('admin.hospitalisations.edit', $hospitalisation->hospitalisation_id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.observations.show1', $hospitalisation->hospitalisation_id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> Report
                        </a>
                        <a href="{{ route('admin.hospitalisations.show', $hospitalisation->hospitalisation_id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> Voir Détails
                        </a>
                        <form action="{{ route('admin.hospitalisations.destroy', $hospitalisation->hospitalisation_id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Custom CSS -->
<style>
/* Modern Heading */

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

/* Modern Heading 2 */

.modern-heading2 {

font-size: 1.5rem;

font-weight: 500;

color: #d81b21;

text-align: center;

margin: 10px 0;

animation: fadeIn 1.5s ease-in-out;

}

/* Filter Section */

.filter-section {

background: #ffffff;

padding: 20px;

border-radius: 10px;

box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);

}

.form-label {

font-weight: 600;

color: #2c3e50;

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

/* Table Styling */

.table {

border-radius: 10px;

overflow: hidden;

box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);

}

.table thead {

background: #2c3e50;

color: white;

}

.table th, .table td {

vertical-align: middle;

}

.table-hover tbody tr:hover {

background-color: rgba(44, 62, 80, 0.05);

}

/* Buttons */

.btn {

border-radius: 8px;

padding: 8px 16px;

font-size: 14px;

transition: background-color 0.3s ease, transform 0.2s ease;

}

.btn:hover {

transform: translateY(-2px);

}

.btn-primary {

background-color: #2c3e50;

border: none;

}

.btn-primary:hover {

background-color: #1a252f;

}

.btn-success {

background-color: #28a745;

border: none;

}

.btn-success:hover {

background-color: #218838;

}

.btn-warning {

background-color: #ffc107;

border: none;

}

.btn-warning:hover {

background-color: #e0a800;

}

.btn-danger {

background-color: #dc3545;

border: none;

}

.btn-danger:hover {

background-color: #c82333;

}</style>

<!-- Font Awesome for Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
@endsection
