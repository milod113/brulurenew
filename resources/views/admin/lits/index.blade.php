@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Les Lits</h1>

    <!-- Add Lit Button -->
    <a href="{{ route('lits.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Add Lit
    </a>

    <!-- Filter Section -->
    <div class="filter-section mb-4">
        <div class="row">
            <!-- Search Input -->
            <div class="col-md-6 mb-3">
                <label for="search" class="form-label">Search Lits:</label>
                <input type="text" id="search" class="form-control" placeholder="Search lits...">
            </div>
        </div>
    </div>

    <!-- Lits Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped" id="litsTable">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Numéro</th>
                    <th scope="col">Salle</th>
                    <th scope="col">Disponible</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lits as $lit)
                <tr>
                    <td>{{ $lit->id }}</td>
                    <td>{{ $lit->numero }}</td>
                    <td>{{ $lit->salle->nom }}</td>
                    <td>{{ $lit->disponible ? 'Oui' : 'Non' }}</td>
                    <td>
                        <a href="{{ route('lits.edit', $lit->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal"
                                onclick="setDeleteAction('{{ route('lits.destroy', $lit->id) }}')">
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
        animation: fadeIn 1.5s ease-in-out;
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

    .table {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .table thead {
        background: #2c3e50;
        color: white;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(44, 62, 80, 0.05);
    }

    .btn {
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 14px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
    }

    .btn-warning {
        background-color: #ffc107;
        border: none;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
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
        const rows = document.querySelectorAll('#litsTable tbody tr');

        rows.forEach(row => {
            const cells = row.getElementsByTagName('td');
            const numero = cells[1].textContent.toLowerCase();

            // Show or hide the row based on the search term
            if (numero.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection
