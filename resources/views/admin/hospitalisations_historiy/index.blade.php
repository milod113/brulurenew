@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Hospitalisation Histories</h1>

    <!-- Search & Add Button -->
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('admin.hospitalisations.histories.all') }}">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search patient name..." value="{{ request('search') }}">
                    <button class="btn btn-secondary" type="submit">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
            hospitalisations-history.create
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.hospitalisations-history.create') }}" class="btn btn-success w-100">
                <i class="fas fa-plus"></i> Add History
            </a>
        </div>
    </div>

    <!-- Histories Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Date Hospitalisation</th>
                    <th scope="col">Patient</th>
                    <th scope="col">Action</th>
                    <th scope="col">Details</th>
                    <th scope="col">Doctor</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($histories as $history)
                <tr>
                    <td>{{ $history->id }}</td>
                    <td>{{ optional($history->hospitalisation)->date_admission ? \Carbon\Carbon::parse($history->hospitalisation->date_admission)->format('d/m/Y') : '-' }}</td>
                    <td>
                        {{ optional($history->hospitalisation->patient)->nom ?? '-' }}
                        {{ optional($history->hospitalisation->patient)->prenom ?? '' }}
                    </td>
                    <td>{{ $history->action }}</td>
                    <td>{{ $history->motif_sortie }}</td>
                    <td>{{ $history->doctor->name ?? '-' }}</td>
                    <td>
                        <a href="#" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No hospitalisation history found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $histories->appends(request()->query())->links() }}
    </div>
</div>

<!-- Style -->
<style>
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
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .table {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-success { background-color: #28a745; border: none; }
    .btn-success:hover { background-color: #218838; }

    .btn-info { background-color: #17a2b8; border: none; }
    .btn-info:hover { background-color: #138496; }

    .btn-secondary { background-color: #6c757d; border: none; }
    .btn-secondary:hover { background-color: #5a6268; }
</style>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
@endsection
