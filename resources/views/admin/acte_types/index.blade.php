@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="modern-heading">Types d'Actes</h1>

    <a href="{{ route('admin.acte-types.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Ajouter un type d'acte
    </a>

    <div class="filter-section mb-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="search" class="form-label">Rechercher :</label>
                <input type="text" id="search" class="form-control" placeholder="Chercher un type d'acte...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-striped" id="actetypesTable">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($actetypes as $type)
                <tr>
                    <td>{{ $type->id }}</td>
                    <td>{{ $type->nom }}</td>
                    <td>
                        <a href="{{ route('admin.acte-types.edit', $type->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <form action="{{ route('admin.acte-types.destroy', $type->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce type d\'acte ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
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

@include('components.delete-modal')

<!-- Reuse same styles and JS as salles -->
@push('styles')
<style>
    /* Include your same styles here (copy from previous view) */
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('search').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#actetypesTable tbody tr');

        rows.forEach(row => {
            const nom = row.getElementsByTagName('td')[1].textContent.toLowerCase();
            row.style.display = nom.includes(searchTerm) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection
