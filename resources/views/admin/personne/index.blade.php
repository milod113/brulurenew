@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Personne Management</h1>

    <!-- Add Personne Button -->
    <a href="{{ route('admin.personne.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Add Personne
    </a>

    <!-- Filter Section -->
    <div class="filter-section mb-4">
        <form method="GET" action="{{ route('admin.personne.index') }}">
            <div class="row">
                <!-- Corps Selector -->
                <div class="col-md-4 mb-3">
                    <label for="corpsSelector" class="form-label">Select Corps:</label>
                    <select name="corps_id" id="corpsSelector" class="form-control" onchange="this.form.submit()">
                        <option value="">All Corps</option>
                        @foreach($corps as $corpsItem)
                            <option value="{{ $corpsItem->id_corps }}" {{ request('corps_id') == $corpsItem->id_corps ? 'selected' : '' }}>{{ $corpsItem->name_fr }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Grade Selector -->
                <div class="col-md-4 mb-3">
                    <label for="gradeSelector" class="form-label">Select Grade:</label>
                    <select name="grade_id" id="gradeSelector" class="form-control" onchange="this.form.submit()">
                        <option value="">All Grades</option>
                        @foreach($grades as $grade)
                            <option value="{{ $grade->id_grade }}" {{ request('grade_id') == $grade->id_grade ? 'selected' : '' }}>{{ $grade->name_fr }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Search Input -->
                <div class="col-md-4 mb-3">
                    <label for="search" class="form-label">Search Personnes:</label>
                    <input type="text" id="search" class="form-control" placeholder="Search personnes...">
                </div>
            </div>
        </form>
    </div>

    <!-- Personne Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped" id="personneTable">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Personne</th>
                    <th scope="col">First Name</th>
                    <th scope="col">Last Name</th>
                    <th scope="col">Date of Birth</th>
                    <th scope="col">Grade</th>
                    <th scope="col">Telephone</th>

                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($personnes as $personne)
                <tr>
                    <td>{{ $personne->id }}</td>
                    <td>{{ $personne->nom }}</td>
                    <td>{{ $personne->prenom }}</td>
                    <td>{{ $personne->date_naissance }}</td>
                    <td>{{ $personne->grade->name_fr ?? 'N/A' }}</td>
                    <td>{{ $personne->telephone ?? 'N/A' }}</td>

                    <td>
                        <a href="{{ route('admin.personne.edit', $personne->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal"
                                onclick="setDeleteAction('{{ route('admin.personne.destroy', $personne->id) }}')">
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
    // Dynamic search functionality
    document.getElementById('search').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#personneTable tbody tr');

        rows.forEach(row => {
            const cells = row.getElementsByTagName('td');
            const fullName = cells[1].textContent.toLowerCase() + ' ' + cells[2].textContent.toLowerCase();

            if (fullName.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
