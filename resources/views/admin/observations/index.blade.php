@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Observations</h1>
    <h2 class="modern-heading2">Service de chirurgie plastique, reconstructrice et brûlés</h2>

    <!-- Add Observation Button -->
    <div class="mb-4">
        <a href="{{ route('admin.observations.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i> Ajouter une Observation
        </a>
    </div>

    <!-- Observations Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Titre</th>
                    <th scope="col">Observation</th>
                    <th scope="col">Date et Heure</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($observations as $observation)
                <tr>
                    <td>{{ $observation->titre_observation }}</td>
                    <td>{{ Str::limit($observation->observation, 50, '...') }}</td>
                    <td>{{ \Carbon\Carbon::parse($observation->datetime)->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.observations.show', $observation->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="#" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.observations.destroy', $observation->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette observation ?');">
                                <i class="fas fa-trash"></i>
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

/* Modern Heading 2 */
.modern-heading2 {
    font-size: 1.5rem;
    font-weight: 500;
    color: #d81b21;
    text-align: center;
    margin: 10px 0;
    animation: fadeIn 1.5s ease-in-out;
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
@endsection
