@extends('layouts.app') {{-- Or your main layout --}}

@section('content')
<div class="container">
    <h2>Nouvelle Sortie d'Hospitalisation</h2>

    <form action="{{ route('admin.hospitalisation.histories.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Patient hospitalisé</label>
            <select name="hospitalisation_id" id="hospitalisation_id" class="form-select" required>
                <option value="">-- Sélectionner un patient --</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}">
                        {{ $hospitalisation->patient->nom }} {{ $hospitalisation->patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="motif_sortie" class="form-label">Motif de sortie</label>
            <input type="text" name="motif_sortie" id="motif_sortie" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" name="date_sortie" id="date_sortie" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
