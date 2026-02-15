@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Évaluations Respiratoires</h1>

    <!-- Add Evaluation Button -->
    <a href="{{ route('admin.evaluation_respiratoire.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Ajouter Évaluation
    </a>

    <!-- Filter Section -->
    <div class="filter-section mb-4">
        <div class="row">
            <!-- Search Input -->
            <div class="col-md-6 mb-3">
                <label for="search" class="form-label">Chercher Évaluations :</label>
                <input type="text" id="search" class="form-control" placeholder="Rechercher par nom de patient ou hospitalisation...">
            </div>
        </div>
    </div>

    <!-- Evaluations Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped" id="evaluationsTable">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nom du Patient</th> <!-- Column for Patient Name -->
                    <th scope="col">Date de l'Évaluation</th>
                    <th scope="col">Signes Brûlure Voies Aériennes</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($evaluations as $evaluation)
                <tr>
                    <td>{{ $evaluation->evaluation_respiratoire_id }}</td>
                    <td>{{ $evaluation->hospitalisation->patient->nom }} {{ $evaluation->hospitalisation->patient->prenom }}</td> <!-- Display Patient Name -->
                    <td>{{ \Carbon\Carbon::parse($evaluation->created_at)->format('d/m/Y') }}</td>
                    <td>{{ $evaluation->signes_brulure_voies_aeriennes }}</td>
                    <td>
                        <a href="{{ route('admin.evaluation_respiratoire.edit', $evaluation->evaluation_respiratoire_id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                       <a href="{{ route('admin.evaluation_respiratoire.show', $evaluation->evaluation_respiratoire_id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> Voir Détails
                        </a>
                        <form action="{{ route('admin.evaluation_respiratoire.destroy', $evaluation->evaluation_respiratoire_id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Supprimer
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

    /* Additional styles as needed... */
</style>

<!-- JavaScript for Dynamic Search -->
<script>
    document.getElementById('search').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        filterTable(searchTerm);
    });

    function filterTable(searchTerm) {
        const rows = document.querySelectorAll('#evaluationsTable tbody tr');

        rows.forEach(row => {
            const cells = row.getElementsByTagName('td');
            const patientName = cells[1].textContent.toLowerCase(); // Patient Name column
            const dateEvaluation = cells[2].textContent.toLowerCase(); // Date Evaluation column

            // Show or hide the row based on the search term
            const matchesSearch = patientName.includes(searchTerm) || dateEvaluation.includes(searchTerm);

            if (matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection
