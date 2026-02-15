@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Prescriptions</h1>

    <!-- Add Prescription Button -->
    <a href="{{ route('admin.prescriptions.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Add Prescription
    </a>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.prescriptions.search') }}" class="mb-4">
        <div class="mb-4">
            <label for="startDate" class="form-label">Start Date:</label>
            <input type="date" id="startDate" name="start_date" class="form-control" required>
        </div>

        <div class="mb-4">
            <label for="endDate" class="form-label">End Date:</label>
            <input type="date" id="endDate" name="end_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-secondary ml-2">Clear Search</a>
    </form>

    <!-- Patient Name Search Input -->
    <div class="mb-4">
        <label for="patientSearch" class="form-label">Search by Patient Name:</label>
        <input type="text" id="patientSearch" class="form-control" placeholder="Search by patient name..." oninput="filterTable()">
    </div>

    <!-- Prescriptions Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped" id="prescriptionsTable">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Patient Name</th>
                    <th scope="col">Date</th>
                    <th scope="col">Etat</th>
                    <th scope="col">Status Message</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescriptions as $prescription)
                <tr>
                    <td>{{ $prescription->id }}</td>
<td>
    @if ($prescription->hospitalisation && $prescription->hospitalisation->patient)
        {{ $prescription->hospitalisation->patient->nom }} {{ $prescription->hospitalisation->patient->prenom }}
    @else
        Patient non disponible
    @endif
</td>                    <td>{{ $prescription->date }}</td>
                    <td>{{ $prescription->etat }}</td>
                    <td>
                        @if($prescription->etat == 1)
                            <span class="text-danger">Prescription is already filled.</span>
                        @else
                            <span class="text-info">Prescription is available for filling.</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.prescriptions.edit', $prescription->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.prescriptions.destroy', $prescription->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                        @if($prescription->etat == 1)
                            <a href="{{ route('admin.prescriptions.show', $prescription->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-file-prescription"></i> Show Prescription
                            </a>
                        @else
                            <a href="{{ route('admin.details_prescriptions.create', ['id_prescription' => $prescription->id]) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-file-prescription"></i> Details Presc
                            </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Custom CSS -->
<style>
    /* Your existing CSS code */
</style>

<!-- Font Awesome for Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<!-- JavaScript for Dynamic Search -->
<script>
    function filterTable() {
        const searchTerm = document.getElementById('patientSearch').value.toLowerCase();
        const rows = document.querySelectorAll('#prescriptionsTable tbody tr');

        rows.forEach(row => {
            const patientName = row.cells[1].textContent.toLowerCase(); // Assuming the patient name is in the second column.

            // Show or hide the row based on the search term
            if (patientName.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

@endsection
