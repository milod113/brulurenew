@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Détails de la Photo Initiale de Brûlure</h1>

    <div class="mb-4">
        <label class="form-label fw-bold">Hospitalisation</label>
        <p>{{ $photo->hospitalisation->patient->nom }} {{ $photo->hospitalisation->patient->prenom }}</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <h5>Photo de la Tête</h5>
            @if($photo->tete)
                <a href="{{ asset('storage/' . $photo->tete) }}" target="_blank">
                    <img src="{{ asset('storage/' . $photo->tete) }}" alt="Tête" class="img-fluid">
                </a>
            @else
                <p>Aucune photo disponible</p>
            @endif
        </div>

        <div class="col-md-6">
            <h5>Photo du Cou</h5>
            @if($photo->cou)
                <a href="{{ asset('storage/' . $photo->cou) }}" target="_blank">
                    <img src="{{ asset('storage/' . $photo->cou) }}" alt="Cou" class="img-fluid">
                </a>
            @else
                <p>Aucune photo disponible</p>
            @endif
        </div>

        <div class="col-md-6">
            <h5>Photo du Torse Antérieur</h5>
            @if($photo->torse_ant)
                <a href="{{ asset('storage/' . $photo->torse_ant) }}" target="_blank">
                    <img src="{{ asset('storage/' . $photo->torse_ant) }}" alt="Torse Antérieur" class="img-fluid">
                </a>
            @else
                <p>Aucune photo disponible</p>
            @endif
        </div>

        <div class="col-md-6">
            <h5>Photo du Torse Postérieur</h5>
            @if($photo->torse_post)
                <a href="{{ asset('storage/' . $photo->torse_post) }}" target="_blank">
                    <img src="{{ asset('storage/' . $photo->torse_post) }}" alt="Torse Postérieur" class="img-fluid">
                </a>
            @else
                <p>Aucune photo disponible</p>
            @endif
        </div>

        <div class="col-md-6">
            <h5>Photo de l'Abdomen</h5>
            @if($photo->abdomen)
                <a href="{{ asset('storage/' . $photo->abdomen) }}" target="_blank">
                    <img src="{{ asset('storage/' . $photo->abdomen) }}" alt="Abdomen" class="img-fluid">
                </a>
            @else
                <p>Aucune photo disponible</p>
            @endif
        </div>

        <div class="col-md-6">
            <h5>Photo du Membre Supérieur</h5>
            @if($photo->membre_sup)
                <a href="{{ asset('storage/' . $photo->membre_sup) }}" target="_blank">
                    <img src="{{ asset('storage/' . $photo->membre_sup) }}" alt="Membre Supérieur" class="img-fluid">
                </a>
            @else
                <p>Aucune photo disponible</p>
            @endif
        </div>

        <div class="col-md-6">
            <h5>Photo du Membre Inférieur</h5>
            @if($photo->membre_inf)
                <a href="{{ asset('storage/' . $photo->membre_inf) }}" target="_blank">
                    <img src="{{ asset('storage/' . $photo->membre_inf) }}" alt="Membre Inférieur" class="img-fluid">
                </a>
            @else
                <p>Aucune photo disponible</p>
            @endif
        </div>

        <div class="col-md-6">
            <h5>Photo des Mains et Pieds</h5>
            @if($photo->mains_pieds)
                <a href="{{ asset('storage/' . $photo->mains_pieds) }}" target="_blank">
                    <img src="{{ asset('storage/' . $photo->mains_pieds) }}" alt="Mains et Pieds" class="img-fluid">
                </a>
            @else
                <p>Aucune photo disponible</p>
            @endif
        </div>

        <div class="col-md-6">
            <h5>Photo de la Périnée</h5>
            @if($photo->perinee)
                <a href="{{ asset('storage/' . $photo->perinee) }}" target="_blank">
                    <img src="{{ asset('storage/' . $photo->perinee) }}" alt="Périnée" class="img-fluid">
                </a>
            @else
                <p>Aucune photo disponible</p>
            @endif
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('admin.photos_initiales.edit', $photo->id) }}" class="btn btn-custom btn-lg">Modifier</a>
        <a href="{{ route('admin.photos_initiales.index') }}" class="btn btn-secondary btn-lg">Retourner</a>
    </div>
</div>
@endsection
