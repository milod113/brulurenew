@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">🗓️ Les Rendez-vous</h1>

    <!-- Add Rendez-vous Button -->
    <div class="text-end mb-4">
        <a href="{{ route('admin.rendezvous.create', ['hospitalisation_id' => $hospitalisation->hospitalisation_id]) }}" class="btn btn-success shadow">
            <i class="fas fa-calendar-plus me-2"></i> Ajouter un Rendez-vous
        </a>
    </div>

    <!-- Filter Section -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row g-3">
                <!-- Search Input -->
                <div class="col-md-6">
                    <label for="search" class="form-label">🔍 Rechercher :</label>
                    <input type="text" id="search" class="form-control" placeholder="Par patient ou médecin...">
                </div>

                <!-- Date Filter -->
                <div class="col-md-6">
                    <label for="dateFilter" class="form-label">📅 Filtrer par Date :</label>
                    <input type="date" id="dateFilter" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- Rendez-vous Table -->
    <div class="table-responsive shadow-sm">
        <table class="table table-hover table-striped align-middle" id="rendezVousTable">
            <thead class="table-dark position-sticky top-0">
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rendezVous as $rdv)
                <tr data-patient-name="{{ $rdv->hospitalisation->patient->name }}" data-doctor-name="{{ $rdv->user->nom }}">
                    <td>{{ $rdv->id }}</td>
                    <td><i class="fas fa-user-injured me-1 text-secondary"></i> {{ $rdv->hospitalisation->patient->nom }}</td>
                    <td><i class="fas fa-user-md me-1 text-primary"></i> {{ $rdv->user->nom }}</td>
                    <td>{{ $rdv->date_rendez_vous }}</td>
                    <td>{{ $rdv->heure_rendez_vous }}</td>
                    <td>{{ $rdv->motif }}</td>
                    <td>
                        <span class="badge
                            @if($rdv->statut == 'en_attente') bg-warning text-dark
                            @elseif($rdv->statut == 'confirmé') bg-success
                            @elseif($rdv->statut == 'annulé') bg-danger
                            @else bg-secondary @endif">
                            {{ ucfirst($rdv->statut) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.rendezvous.edit', $rdv->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger"
                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                            onclick="setDeleteAction('{{ route('admin.rendezvous.edit', $rdv->id) }}')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3 d-flex justify-content-center">
        {{ $rendezVous->links() }}
    </div>
</div>

@include('components.delete-modal')

<!-- Styles -->
<style>
    .modern-heading {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        text-align: center;
        margin: 30px 0;
        position: relative;
        animation: fadeIn 1.2s ease-in-out;
    }

    .modern-heading::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: -8px;
        width: 60px;
        height: 4px;
        background-color: #0d6efd;
        transform: translateX(-50%);
        border-radius: 5px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    table thead th {
        position: sticky;
        top: 0;
        background-color: #343a40 !important;
        z-index: 1;
    }

    .btn:hover {
        transform: scale(1.05);
        transition: transform 0.2s ease;
    }

    .table td, .table th {
        vertical-align: middle;
    }
</style>

<!-- Scripts -->
<script>
    document.getElementById('search').addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase();
        filterTable(searchTerm, document.getElementById('dateFilter').value);
    });

    document.getElementById('dateFilter').addEventListener('change', function () {
        filterTable(document.getElementById('search').value.toLowerCase(), this.value);
    });

    function filterTable(searchTerm, selectedDate) {
        const rows = document.querySelectorAll('#rendezVousTable tbody tr');
        rows.forEach(row => {
            const cells = row.getElementsByTagName('td');
            const patient = cells[1].textContent.toLowerCase();
            const doctor = cells[2].textContent.toLowerCase();
            const date = cells[3].textContent;

            const matchSearch = patient.includes(searchTerm) || doctor.includes(searchTerm);
            const matchDate = !selectedDate || date.includes(selectedDate);

            row.style.display = (matchSearch && matchDate) ? '' : 'none';
        });
    }
</script>

<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
