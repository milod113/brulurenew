@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Modern Heading -->
    <h1 class="modern-heading">Add Salle</h1>

    <!-- Create Salle Form -->
    <form action="{{ route('salles.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="nom" class="form-label">Nom de la Salle</label>
            <input type="text" name="nom" id="nom" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="capacite" class="form-label">Capacité</label>
            <input type="number" name="capacite" id="capacite" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save Salle</button>
        <a href="{{ route('salles.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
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

    .btn-secondary {
        background-color: #6c757d;
        border: none;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }
</style>

<!-- Font Awesome for Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
@endsection
