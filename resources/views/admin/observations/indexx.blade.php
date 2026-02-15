@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="header bg-gradient-primary rounded-lg shadow-lg mb-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 text-white mb-3">
                        <i class="fas fa-file-medical-alt mr-2"></i>Gestion des Observations
                    </h1>
                    <h2 class="text-white mb-0">
                        Service de chirurgie plastique, reconstructrice et brûlés
                    </h2>
                </div>
                <div class="col-lg-4 text-lg-right">
                    <a href="{{ route('admin.observations.create') }}" class="btn btn-light btn-lg shadow-sm">
                        <i class="fas fa-plus-circle mr-2"></i>Nouvelle Observation
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card shadow-lg border-0">
        <!-- Card Header -->
        <div class="card-header bg-white py-3 border-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-list mr-2"></i>Liste des Observations
                    </h5>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Rechercher une observation...">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Observations Table -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col" class="ps-4">Titre</th>
                            <th scope="col">Contenu</th>
                            <th scope="col">Date/Heure</th>
                            <th scope="col">Patient</th>
                            <th scope="col">Médecin</th>
                            <th scope="col" class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($observations as $observation)
                        <tr>
                            <td class="ps-4 fw-bold text-primary">
                                {{ $observation->titre_observation }}
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px;">
                                    {{ $observation->observation }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ \Carbon\Carbon::parse($observation->datetime)->format('d/m/Y H:i') }}
                                </span>
                            </td>
                            <td>
                                {{ $observation->hospitalisation->patient->nom }}
                                {{ $observation->hospitalisation->patient->prenom }}
                            </td>
                            <td>
                                <span class="badge bg-light text-dark">
                                    {{ $observation->user->name }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.observations.show', $observation->id) }}"
                                       class="btn btn-sm btn-outline-primary rounded-start"
                                       data-bs-toggle="tooltip" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="#"
                                       class="btn btn-sm btn-outline-warning"
                                       data-bs-toggle="tooltip" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.observations.destroy', $observation->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-end"
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette observation ?');"
                                                data-bs-toggle="tooltip" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Card Footer with Pagination -->
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Affichage de <span class="fw-bold">{{ $observations->firstItem() }}</span> à
                    <span class="fw-bold">{{ $observations->lastItem() }}</span> sur
                    <span class="fw-bold">{{ $observations->total() }}</span> observations
                </div>
                <nav aria-label="Page navigation">
                    {{ $observations->links() }}
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS -->
<style>
    body {
        background-color: #f8f9fa;
    }

    .header {
        background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
        position: relative;
        overflow: hidden;
    }

    .header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 L0,100 Z" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/></svg>');
        background-size: 50px 50px;
        opacity: 0.3;
    }

    .card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        border-bottom: 2px solid #e9ecef;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .badge {
        padding: 0.35em 0.65em;
        font-weight: 500;
        font-size: 0.75em;
    }

    .btn-group .btn {
        border-radius: 0;
    }

    .btn-group .btn:first-child {
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
    }

    .btn-group .btn:last-child {
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }

    .pagination .page-item.active .page-link {
        background-color: #3a7bd5;
        border-color: #3a7bd5;
    }

    .pagination .page-link {
        color: #3a7bd5;
    }

    @media (max-width: 768px) {
        .header {
            text-align: center;
        }

        .header .btn {
            margin-top: 1rem;
            width: 100%;
        }

        .table-responsive {
            border: none;
        }
    }
</style>

<!-- Font Awesome for Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<!-- Bootstrap Tooltips -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endsection
