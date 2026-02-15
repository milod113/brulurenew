@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Ajouter Photo Initiale de Brûlure</h1>
    <form action="{{ route('admin.photos_initiales.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        @csrf

        <!-- Hospitalisation Dropdown -->
        <div class="mb-4">
            <label for="hospitalisation_id" class="form-label fw-bold">Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select form-select-lg" required>
                <option value="" disabled selected>Sélectionner une hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}">{{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}</option>
                @endforeach
            </select>
        </div>

        <!-- File Upload Sections -->
        <div class="row g-4">
            <!-- Tête -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <label for="tete" class="form-label fw-bold">Photo de la Tête</label>
                        <input type="file" name="tete" class="form-control" accept="image/*">
                        @error('tete')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Cou -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <label for="cou" class="form-label fw-bold">Photo du Cou</label>
                        <input type="file" name="cou" class="form-control" accept="image/*">
                        @error('cou')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Torse Antérieur -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <label for="torse_ant" class="form-label fw-bold">Photo du Torse Antérieur</label>
                        <input type="file" name="torse_ant" class="form-control" accept="image/*">
                        @error('torse_ant')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Torse Postérieur -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <label for="torse_post" class="form-label fw-bold">Photo du Torse Postérieur</label>
                        <input type="file" name="torse_post" class="form-control" accept="image/*">
                        @error('torse_post')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Abdomen -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <label for="abdomen" class="form-label fw-bold">Photo de l'Abdomen</label>
                        <input type="file" name="abdomen" class="form-control" accept="image/*">
                        @error('abdomen')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Membre Supérieur -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <label for="membre_sup" class="form-label fw-bold">Photo du Membre Supérieur</label>
                        <input type="file" name="membre_sup" class="form-control" accept="image/*">
                        @error('membre_sup')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Membre Inférieur -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <label for="membre_inf" class="form-label fw-bold">Photo du Membre Inférieur</label>
                        <input type="file" name="membre_inf" class="form-control" accept="image/*">
                        @error('membre_inf')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Mains et Pieds -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <label for="mains_pieds" class="form-label fw-bold">Photo des Mains et Pieds</label>
                        <input type="file" name="mains_pieds" class="form-control" accept="image/*">
                        @error('mains_pieds')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Périnée -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <label for="perinee" class="form-label fw-bold">Photo de la Périnée</label>
                        <input type="file" name="perinee" class="form-control" accept="image/*">
                        @error('perinee')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-custom btn-lg">Sauvgarder</button>
        </div>
    </form>
</div>
@endsection

<style>
    body {
        background-color: #f8f9fa;
    }

    .container {
        max-width: 1200px;
    }

    h1 {
        color: #2c3e50;
        font-weight: bold;
    }

    .card {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-custom {
    background-color: #ffc107; /* Yellow color */
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 8px;
    color: white; /* Text color */
    transition: background-color 0.15s ease-in-out;
}

.btn-custom:hover {
    background-color: green; /* Darker yellow on hover */
}



    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .form-control {
        border-radius: 8px;
        padding: 10px;
        border: 1px solid #ced4da;
    }

    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
        padding: 10px 20px;
        font-size: 16px;
        border-radius: 8px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .text-danger {
        font-size: 14px;
    }
/* Custom styles for file input */
.form-control[type="file"] {
    position: relative;
    overflow: hidden;
    display: block;
    width: 100%;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control[type="file"]::file-selector-button {
    padding: 0.375rem 1rem;
    font-size: 1rem;
    color: #fff;
    background-color: #007bff;
    border: none;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
}

.form-control[type="file"]::file-selector-button:hover {
    background-color: #0056b3;
}

.form-control[type="file"]::file-selector-button:focus {
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

</style>
