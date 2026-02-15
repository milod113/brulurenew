@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Les Enregistrements Hémodynamiques</h1>

    <!-- Add Hemodynamic Record Button -->
    <a href="{{ route('admin.hemodynamics.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Add Hemodynamic Record
    </a>

    <!-- Filter Section -->
    <div class="filter-section mb-4">
        <div class="row">
            <!-- Search Input -->
            <div class="col-md-6 mb-3">
                <label for="search" class="form-label">Search Hemodynamic Records:</label>
                <input type="text" id="search" class="form-control" placeholder="Search by patient name or date...">
            </div>
        </div>
    </div>

    <!-- Hemodynamic Records Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped" id="hemodynamicTable">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Patient Name</th>
                    <th scope="col">Heart Rate (bpm)</th>
                    <th scope="col">Blood Pressure (mmHg)</th>
                    <th scope="col">Temperature (°C)</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hemodynamics as $hemodynamic)
                <tr>
                    <td>{{ $hemodynamic->id }}</td>
                    <td>{{ $hemodynamic->hospitalisation->patient->nom }} {{ $hemodynamic->hospitalisation->patient->prenom }}</td>
                    <td>{{ $hemodynamic->heart_rate }}</td>
                    <td>{{ $hemodynamic->blood_pressure_systolic }}/{{ $hemodynamic->blood_pressure_diastolic }}</td>
                    <td>{{ $hemodynamic->temperature }}</td>
                    <td>
                        <a href="{{ route('admin.hemodynamics.show', $hemodynamic->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('admin.hemodynamics.edit', $hemodynamic->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal"
                                onclick="setDeleteAction('{{ route('admin.hemodynamics.destroy', $hemodynamic->id) }}')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Include the Delete Modal -->
@include('components.delete-modal')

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
    }
</style>

<!-- Font Awesome for Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<!-- JavaScript for Dynamic Search -->
<script>
    document.getElementById('search').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        filterTable(searchTerm);
    });

    function filterTable(searchTerm) {
        const rows = document.querySelectorAll('#hemodynamicTable tbody tr');

        rows.forEach(row => {
            const cells = row.getElementsByTagName('td');
            const patientName = cells[1].textContent.toLowerCase();
            const heartRate = cells[2].textContent.toLowerCase();

            // Show or hide the row based on the search term
            const matchesSearch = patientName.includes(searchTerm) || heartRate.includes(searchTerm);

            if (matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection
