@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier Photo Initiale de Brûlure</h1>
    <form action="{{ route('admin.photos_initiales.update', $photo->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select" required>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}" {{ $hospitalisation->hospitalisation_id == $photo->hospitalisation_id ? 'selected' : '' }}>
                        {{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="tete" class="form-label">Photo de la Tête</label>
            <div>
                @if($photo->tete)
                    <img src="{{ asset('storage/' . $photo->tete) }}" alt="Tête" class="img-thumbnail" style="width: 100px;">
                @endif
            </div>
            <input type="file" name="tete" class="form-control" accept="image/*">
            @error('tete')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="cou" class="form-label">Photo du Cou</label>
            <div>
                @if($photo->cou)
                    <img src="{{ asset('storage/' . $photo->cou) }}" alt="Cou" class="img-thumbnail" style="width: 100px;">
                @endif
            </div>
            <input type="file" name="cou" class="form-control" accept="image/*">
            @error('cou')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="torse_ant" class="form-label">Photo du Torse Antérieur</label>
            <div>
                @if($photo->torse_ant)
                    <img src="{{ asset('storage/' . $photo->torse_ant) }}" alt="Torse Antérieur" class="img-thumbnail" style="width: 100px;">
                @endif
            </div>
            <input type="file" name="torse_ant" class="form-control" accept="image/*">
            @error('torse_ant')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="torse_post" class="form-label">Photo du Torse Postérieur</label>
            <div>
                @if($photo->torse_post)
                    <img src="{{ asset('storage/' . $photo->torse_post) }}" alt="Torse Postérieur" class="img-thumbnail" style="width: 100px;">
                @endif
            </div>
            <input type="file" name="torse_post" class="form-control" accept="image/*">
            @error('torse_post')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="abdomen" class="form-label">Photo de l'Abdomen</label>
            <div>
                @if($photo->abdomen)
                    <img src="{{ asset('storage/' . $photo->abdomen) }}" alt="Abdomen" class="img-thumbnail" style="width: 100px;">
                @endif
            </div>
            <input type="file" name="abdomen" class="form-control" accept="image/*">
            @error('abdomen')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="membre_sup" class="form-label">Photo du Membre Supérieur</label>
            <div>
                @if($photo->membre_sup)
                    <img src="{{ asset('storage/' . $photo->membre_sup) }}" alt="Membre Supérieur" class="img-thumbnail" style="width: 100px;">
                @endif
            </div>
            <input type="file" name="membre_sup" class="form-control" accept="image/*">
            @error('membre_sup')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="membre_inf" class="form-label">Photo du Membre Inférieur</label>
            <div>
                @if($photo->membre_inf)
                    <img src="{{ asset('storage/' . $photo->membre_inf) }}" alt="Membre Inférieur" class="img-thumbnail" style="width: 100px;">
                @endif
            </div>
            <input type="file" name="membre_inf" class="form-control" accept="image/*">
            @error('membre_inf')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="mains_pieds" class="form-label">Photo des Mains et Pieds</label>
            <div>
                @if($photo->mains_pieds)
                    <img src="{{ asset('storage/' . $photo->mains_pieds) }}" alt="Mains et Pieds" class="img-thumbnail" style="width: 100px;">
                @endif
            </div>
            <input type="file" name="mains_pieds" class="form-control" accept="image/*">
            @error('mains_pieds')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="perinee" class="form-label">Photo de la Périnée</label>
            <div>
                @if($photo->perinee)
                    <img src="{{ asset('storage/' . $photo->perinee) }}" alt="Périnée" class="img-thumbnail" style="width: 100px;">
                @endif
            </div>
            <input type="file" name="perinee" class="form-control" accept="image/*">
            @error('perinee')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-custom btn-lg">Maitre A jour</button>
        </div>
    </form>
</div>
@endsection
<style>
    body {
        background-color: #f8f9fa;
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
    background-color: #e0a800; /* Darker yellow on hover */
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
        background-color: #00ffaa;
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
