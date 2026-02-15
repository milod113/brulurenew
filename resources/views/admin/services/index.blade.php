@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Les Services</h1>

    <!-- Add Service Button -->
    <a href="{{ route('admin.services.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Add Service
    </a>

    <!-- Filter Section -->
    <div class="filter-section mb-4">
        <div class="row">
            <!-- Type Service Filter -->
            <div class="col-md-6 mb-3">
                <label for="typeServiceFilter" class="form-label">Filter by Type Service:</label>
                <select id="typeServiceFilter" class="form-select">
                    <option value="">All Type Services</option>
                    @foreach($typeServices as $typeService)
                        <option value="{{ $typeService->id }}">{{ $typeService->type_service }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Search Input -->
            <div class="col-md-6 mb-3">
                <label for="search" class="form-label">Search Services:</label>
                <input type="text" id="search" class="form-control" placeholder="Search services...">
            </div>
        </div>
    </div>

    <!-- Services Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped" id="servicesTable">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Service Arabe</th>
                    <th scope="col">Service Fr</th>
                    <th scope="col">Type Service</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                <tr data-type-service-id="{{ $service->type_service_id }}">
                    <td>{{ $service->id }}</td>
                    <td>{{ $service->service_ar }}</td>
                    <td>{{ $service->service_fr }}</td>
                    <td>{{ $service->type_service_name }}</td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal"
                                onclick="setDeleteAction('{{ route('admin.services.destroy', $service->id) }}')">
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

<!-- JavaScript for Dynamic Search and Filtering -->
<script>
    document.getElementById('search').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        filterTable(searchTerm, document.getElementById('typeServiceFilter').value);
    });

    document.getElementById('typeServiceFilter').addEventListener('change', function() {
        const selectedTypeService = this.value;
        filterTable(document.getElementById('search').value.toLowerCase(), selectedTypeService);
    });

    function filterTable(searchTerm, typeServiceId) {
        const rows = document.querySelectorAll('#servicesTable tbody tr');

        rows.forEach(row => {
            const cells = row.getElementsByTagName('td');
            const serviceAr = cells[1].textContent.toLowerCase();
            const serviceFr = cells[2].textContent.toLowerCase();
            const typeService = row.getAttribute('data-type-service-id'); // Get the type service ID from the row

            // Show or hide the row based on the search term and selected type service
            const matchesSearch = serviceAr.includes(searchTerm) || serviceFr.includes(searchTerm);
            const matchesTypeService = !typeServiceId || typeService == typeServiceId;

            if (matchesSearch && matchesTypeService) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection
