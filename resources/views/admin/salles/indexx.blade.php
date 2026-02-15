@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Les Salles</h1>

    <!-- Add Salle Button -->
    <a href="{{ route('salles.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Add Salle
    </a>

    <!-- Filter Section -->
    <div class="filter-section mb-4">
        <div class="row">
            <!-- Search Input -->
            <div class="col-md-6 mb-3">
                <label for="search" class="form-label">Search Salles:</label>
                <input type="text" id="search" class="form-control" placeholder="Search salles...">
            </div>
        </div>
    </div>

    <!-- Salles Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped" id="sallesTable">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Capacité</th>
                    <th scope="col">Lits Disponibles</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salles as $salle)
                <tr>
                    <td>{{ $salle->id }}</td>
                    <td>{{ $salle->nom }}</td>
                    <td>{{ $salle->capacite }}</td>
                    <td>{{ $salle->available_count }}</td> <!-- New column for available lits -->

                    <td>
                        <a href="{{ route('salles.edit', $salle->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.hospitalisations.lits.par_salle', $salle->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-bed"></i> Voir les lits
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal"
                                onclick="setDeleteAction('{{ route('salles.destroy', $salle->id) }}')">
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

    .form-control {
        border-radius: 8px;
        border: 1px solid #ced4da;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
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
        const rows = document.querySelectorAll('#sallesTable tbody tr');

        rows.forEach(row => {
            const cells = row.getElementsByTagName('td');
            const nom = cells[1].textContent.toLowerCase();

            // Show or hide the row based on the search term
            if (nom.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection
