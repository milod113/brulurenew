@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="modern-heading">Ajouter un Type d'Acte</h1>

    <div class="filter-section">
        <form action="{{ route('admin.acte-types.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nom" class="form-label">Nom du type d'acte :</label>
                <input type="text" name="name" id="description" class="form-control" required>
                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="abbreviation" class="form-label">Abréviation (optionnelle) :</label>
                <input type="text" name="abbreviation" id="abbreviation" class="form-control">
                @error('abbreviation')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="acte_category_id" class="form-label">Catégorie :</label>
                <select name="acte_category_id" id="acte_category_id" class="form-control" required>
                    <option value="">-- Sélectionner une catégorie --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('acte_category_id')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Enregistrer
            </button>
            <a href="{{ route('admin.acte-types.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </form>
    </div>
</div>

@push('styles')
<style>
    /* Ajoute ici tes styles personnalisés si besoin */
</style>
@endpush
@endsection
