@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Hospitalisation</h1>
    <form action="{{ route('admin.hospitalisations.update', $hospitalisation->hospitalisation_id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="form-group">
            <label for="patient_id">Patient</label>
            <select name="patient_id" class="form-control" required>
                @foreach($patients as $patient)
                    <option value="{{ $patient->patient_id }}" {{ $hospitalisation->patient_id == $patient->patient_id ? 'selected' : '' }}>
                        {{ $patient->nom }} {{ $patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="date_admission">Date Admission</label>
            <input type="date" name="date_admission" class="form-control" value="{{ $hospitalisation->date_admission->format('Y-m-d') }}" required>
        </div>

        <div class="form-group">
            <label for="date_sortie">Date Sortie</label>
            <input type="date" name="date_sortie" class="form-control" value="{{ $hospitalisation->date_sortie ? $hospitalisation->date_sortie->format('Y-m-d') : '' }}">
        </div>

        <div class="form-group">
            <label for="motif_hospitalisation">Motif Hospitalisation</label>
            <input type="text" name="motif_hospitalisation" class="form-control" value="{{ $hospitalisation->motif_hospitalisation }}" required>
        </div>

        <div class="form-group">
            <label for="service_hospitalisation">Service Hospitalisation</label>
            <input type="text" name="service_hospitalisation" class="form-control" value="{{ $hospitalisation->service_hospitalisation }}" required>
        </div>

        <div class="form-group">
            <label for="chambre">Chambre</label>
            <input type="text" name="chambre" class="form-control" value="{{ $hospitalisation->chambre }}">
        </div>

        <div class="form-group">
            <label for="lit">Lit</label>
            <input type="text" name="lit" class="form-control" value="{{ $hospitalisation->lit }}">
        </div>

        <div class="form-group">
            <label for="medecin_traitant">Médecin Traitant</label>
            <input type="text" name="medecin_traitant" class="form-control" value="{{ $hospitalisation->medecin_traitant }}">
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="4">{{ $hospitalisation->notes }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Hospitalisation</button>
    </form>
</div>
@endsection
