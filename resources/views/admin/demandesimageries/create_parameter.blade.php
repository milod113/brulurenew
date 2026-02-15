@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header text-center">
            <h2 class="title-heading">Sortie pour : {{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.hospitalisation.histories.store') }}" method="POST">
                @csrf

                <!-- Hidden hospitalisation ID -->
                <input type="hidden" name="hospitalisation_id" value="{{ $hospitalisation->hospitalisation_id }}">

                <div class="mb-3">
                    <label class="form-label">Motif de sortie</label>
                    <input type="text" name="motif_sortie" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date de sortie</label>
                    <input type="date" name="date_sortie" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .title-heading {
        font-size: 1.5rem; /* Increase font size */
        font-weight: bold; /* Bold text */
        color: #007bff; /* Bootstrap primary color */
        margin: 0; /* Remove default margin */
        text-transform: uppercase; /* Uppercase letters */
    }
    .card-header {
        background-color: #f8f9fa; /* Light background */
        border-bottom: 2px solid #007bff; /* Bottom border */
    }
</style>
@endsection
